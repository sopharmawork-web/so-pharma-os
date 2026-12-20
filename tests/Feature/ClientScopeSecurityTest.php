<?php
namespace Tests\Feature;

use App\Models\Client;
use App\Models\User;
use App\Policies\ClientPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\DB;

final class ClientScopeSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_scope_denies_inactive_and_unassigned_users(): void
    {
        $dept = DB::table('departments')->insertGetId(['name_ar'=>'اختبار','name_en'=>'Test','created_at'=>now(),'updated_at'=>now()]);
        Client::create(['name'=>'Scope test','department_id'=>$dept,'active'=>true,'identity_key'=>hash('sha256','scope-test')]);
        foreach ([
            ['role'=>'ceo','active'=>false,'department_id'=>$dept],
            ['role'=>'manager','active'=>false,'department_id'=>$dept],
            ['role'=>'employee','active'=>true,'department_id'=>null],
            ['role'=>'manager','active'=>true,'department_id'=>null],
        ] as $attributes) {
            $user = new User();
            $user->forceFill($attributes);
            $this->assertFalse((new ClientPolicy())->view($user));
            $this->assertSame(0, Client::query()->visibleTo($user)->count());
        }
        $ceo = new User();
        $ceo->forceFill(['role'=>'ceo','active'=>true,'department_id'=>null]);
        $this->assertSame(1, Client::query()->visibleTo($ceo)->count());
        $client = new Client(['id'=>999,'created_at'=>'2000-01-01','name'=>'Allowed']);
        $this->assertNull($client->id);
        $this->assertNull($client->created_at);
        $this->assertSame('Allowed',$client->name);
    }

    public function test_ceo_can_update_contact_and_employee_cannot(): void
    {
        $dept = DB::table('departments')->insertGetId(['name_ar'=>'اختبار','name_en'=>'Test']);
        $make = function (string $role, string $email) use ($dept): User {
            $id = DB::table('users')->insertGetId([
                'name'=>$role,'email'=>$email,'password'=>'test-only','role'=>$role,
                'active'=>true,'department_id'=>$dept,
            ]);
            return User::findOrFail($id);
        };
        $ceo = $make('ceo','ceo-contact@example.test');
        $employee = $make('employee','employee-contact@example.test');
        $payload = ['name'=>'Contact fixture','contact_name'=>'Example Person',
            'phone'=>'+201012345678','country'=>'مصر','address'=>'Test address','active'=>1,'department_id'=>$dept];
        $this->actingAs($ceo)->post('/clients',$payload)->assertRedirect()->assertSessionHasNoErrors();
        $id = DB::table('clients')->where('name','Contact fixture')->value('id');
        $this->assertNotNull($id);
        $this->get('/clients/'.$id)->assertOk()->assertSee('Example Person')->assertSee('Test address');
        $edited = array_replace($payload,['contact_name'=>'Changed Contact']);
        $this->actingAs($employee)->post('/clients/'.$id.'/update',$edited)->assertForbidden();
        $this->assertDatabaseHas('clients',['id'=>$id,'contact_name'=>'Example Person']);
        $this->actingAs($ceo)->post('/clients/'.$id.'/update',$edited)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('clients',['id'=>$id,'contact_name'=>'Changed Contact','phone'=>'+201012345678']);
    }
}
