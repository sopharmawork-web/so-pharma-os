<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Policies\ClientPolicy;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class ClientController
{
    private function policy(): ClientPolicy
    {
        return new ClientPolicy();
    }

    private function audit(Request $r, int $clientId, string $event, ?Client $before): void
    {
        DB::table('directory_audit')->insert([
            'client_id' => $clientId,
            'actor_id' => $r->user()->id,
            'event' => $event,
            'before' => $before ? json_encode($before, JSON_THROW_ON_ERROR) : null,
            'after' => json_encode(Client::find($clientId), JSON_THROW_ON_ERROR),
            'created_at' => now(),
        ]);
    }

    public function index(Request $r)
    {
        $user = $r->user();
        abort_unless($this->policy()->view($user), 403);
        $filters = $r->validate([
            'search' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
        ]);
        $clients = Client::query()->visibleTo($user)
            ->when(!empty($filters['search']), fn ($q) => $q->where('name', 'like', '%'.$filters['search'].'%'))
            ->when(!empty($filters['country']), fn ($q) => $q->where('country', $filters['country']))
            ->orderBy('name')->paginate(30)->withQueryString();
        return view('clients', [
            'clients' => $clients, 'd' => $filters,
            'departments' => DB::table('departments')->orderBy('name_ar')->get(),
        ]);
    }

    private function fields(Request $r, ?int $excludingId = null): array
    {
        $data = $r->validate([
            'name' => 'required|string|max:255',
            'country' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'contact_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'active' => 'required|boolean',
        ]);
        $data['name'] = trim($data['name']);
        $data['identity_key'] = hash('sha256', json_encode(
            [mb_strtolower($data['name']), mb_strtolower(trim($data['country'] ?? '')), ''],
            JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        ));
        $isDuplicate = Client::query()
            ->when($excludingId !== null, fn ($q) => $q->where('id', '<>', $excludingId))
            ->where('identity_key', $data['identity_key'])->exists();
        if ($data['name'] === '' || $isDuplicate) {
            throw ValidationException::withMessages(['name' => 'اسم العميل مكرر أو غير صالح']);
        }
        return $data;
    }

    public function store(Request $r)
    {
        abort_unless($this->policy()->manage($r->user()), 403);
        try {
            DB::transaction(function () use ($r) {
                $client = Client::create($this->fields($r));
                $this->audit($r, $client->id, 'created', null);
            });
        } catch (UniqueConstraintViolationException $e) {
            throw ValidationException::withMessages(['name' => 'الاسم مكرر']);
        }
        return back();
    }

    public function update(Request $r, int $id)
    {
        abort_unless($this->policy()->manage($r->user()), 403);
        abort_unless(Client::where('id', $id)->exists(), 404);
        try {
            DB::transaction(function () use ($r, $id) {
                $before = Client::lockForUpdate()->find($id);
                abort_unless($before, 404);
                Client::where('id', $id)->update($this->fields($r, $id));
                $this->audit($r, $id, 'updated', $before);
            });
        } catch (UniqueConstraintViolationException $e) {
            throw ValidationException::withMessages(['name' => 'الاسم مكرر']);
        }
        return back();
    }

    public function show(Request $r, int $id)
    {
        $user = $r->user();
        abort_unless($this->policy()->view($user), 403);
        $client = Client::query()->visibleTo($user)->find($id);
        abort_unless($client, 404);
        $isCeoOrManager = in_array($user->role, ['ceo', 'manager'], true);
        $projects = DB::table('projects')->where('client_id', $id)
            ->when($user->role !== 'ceo', fn ($q) => $q->where('department_id', $user->department_id))
            ->when(!$isCeoOrManager, fn ($q) => $q->whereIn('id', DB::table('tasks')
                ->where('department_id', $user->department_id)
                ->where(fn ($t) => $t->where('assignee_id', $user->id)->orWhere('reviewer_id', $user->id))
                ->select('project_id')))
            ->orderByDesc('id')->limit(100)->get();
        $tasks = DB::table('tasks')->leftJoin('users', 'users.id', '=', 'tasks.assignee_id')
            ->where('client_id', $id)
            ->when($user->role !== 'ceo', fn ($q) => $q->where('tasks.department_id', $user->department_id))
            ->when(!$isCeoOrManager, fn ($q) => $q->where(fn ($t) => $t
                ->where('tasks.assignee_id', $user->id)->orWhere('tasks.reviewer_id', $user->id)))
            ->select('tasks.*', 'users.name as assignee')->orderByDesc('tasks.id')->paginate(30);
        $followups = $user->role !== 'ceo' ? collect() : DB::table('client_followups')
            ->join('users', 'users.id', '=', 'client_followups.actor_id')
            ->where('client_id', $id)->select('client_followups.*', 'users.name')
            ->orderByDesc('client_followups.id')->limit(100)->get();
        $history = $user->role !== 'ceo' ? collect() : DB::table('directory_audit')
            ->join('users', 'users.id', '=', 'directory_audit.actor_id')
            ->where('client_id', $id)->select('directory_audit.*', 'users.name as actor_name')
            ->orderByDesc('directory_audit.id')->limit(100)->get();
        return view('client-profile', [
            'client' => $client, 'projects' => $projects, 'tasks' => $tasks,
            'followups' => $followups, 'history' => $history,
            'departments' => DB::table('departments')->orderBy('name_ar')->get(),
        ]);
    }

    public function followup(Request $r, int $id)
    {
        abort_unless($this->policy()->manage($r->user()), 403);
        abort_unless(Client::where('id', $id)->where('active', true)->exists(), 404);
        $data = $r->validate([
            'channel' => 'required|in:phone,email,whatsapp,meeting,other',
            'note' => 'required|string|max:4000',
            'next_date' => 'nullable|date_format:Y-m-d',
        ]);
        DB::table('client_followups')->insert($data + [
            'client_id' => $id, 'actor_id' => $r->user()->id,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        return back();
    }
}
