<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = ['name', 'country', 'email', 'phone', 'contact_name', 'address', 'department_id', 'active', 'identity_key'];

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if (!$user->active || ($user->role !== 'ceo' && !$user->department_id)) {
            return $query->whereRaw('1 = 0');
        }
        if ($user->role === 'ceo') {
            return $query;
        }
        if ($user->role === 'manager') {
            return $query->where('department_id', $user->department_id);
        }
        return $query->whereIn('id', Task::query()
            ->where('department_id', $user->department_id)
            ->where(fn ($q) => $q->where('assignee_id', $user->id)->orWhere('reviewer_id', $user->id))
            ->select('client_id'));
    }
}
