<?php
namespace Tests\Feature;
use App\Models\{Building, Company, Device, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RecordVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_single_workspace_records_are_recovered_and_new_records_remain_visible(): void
    {
        $admin = User::factory()->create(['role'=>'admin','status'=>'approved','company_id'=>null]);
        $staff = User::factory()->create(['role'=>'staff','status'=>'approved','company_id'=>null]);
        $area = Building::create(['name'=>'Saved Lobby','status'=>'active']);
        $migration = require database_path('migrations/2026_09_24_120000_repair_single_workspace_ownership.php');
        $migration->up();
        $migration->up();
        $this->assertDatabaseCount('companies', 1);
        $admin->refresh();
        $this->assertNotNull($admin->company_id);
        $this->assertEquals($admin->company_id, $staff->fresh()->company_id);
        $this->assertEquals($admin->company_id, $area->fresh()->company_id);
        $this->actingAs($admin)->get('/admin/buildings')->assertOk()->assertSee('Saved Lobby');
        $this->post('/admin/buildings', ['name'=>'New Lobby','floor'=>'G','status'=>'active'])->assertSessionHasNoErrors()->assertRedirect();
        $this->get('/admin/buildings')->assertOk()->assertSee('New Lobby');
        $this->post('/admin/devices', ['name'=>'New bin','location'=>'New Lobby','floor'=>'G','status'=>'active'])->assertSessionHasNoErrors()->assertRedirect();
        $this->get('/admin/devices')->assertOk()->assertSee('New bin');
        $this->get('/admin/users')->assertOk()->assertSee($staff->name);
        $other = Company::create(['name'=>'Other']);
        Building::create(['name'=>'Other private location','company_id'=>$other->id,'status'=>'active']);
        $this->get('/admin/buildings')->assertDontSee('Other private location');
    }

    public function test_ambiguous_legacy_records_are_not_assigned_to_an_arbitrary_admin(): void
    {
        User::factory()->count(2)->create(['role'=>'admin','status'=>'approved','company_id'=>null]);
        $area=Building::create(['name'=>'Unknown owner','status'=>'active']);
        (require database_path('migrations/2026_09_24_120000_repair_single_workspace_ownership.php'))->up();
        $this->assertDatabaseCount('companies', 0);
        $this->assertNull($area->fresh()->company_id);
    }

    public function test_admin_without_company_cannot_save_invisible_records(): void
    {
        $admin=User::factory()->create(['role'=>'admin','status'=>'approved','company_id'=>null]);
        $this->actingAs($admin)->post('/admin/buildings',['name'=>'Invisible','status'=>'active'])->assertRedirect(route('company-setup'));
        $this->get('/company-setup')->assertOk();
        $this->assertDatabaseCount('buildings',0);
    }

    public function test_super_admin_must_link_new_admin_to_a_company(): void
    {
        $super=User::factory()->create(['role'=>'super_admin','status'=>'approved']);
        $this->actingAs($super);
        $data=['name'=>'New Admin','email'=>'new@example.test','password'=>'test-password','password_confirmation'=>'test-password'];
        $this->post('/super-admin/admins',$data)->assertSessionHasErrors('company_name');
        $this->post('/super-admin/admins',$data+['company_name'=>'New Company'])->assertSessionHasNoErrors()->assertRedirect();
        $admin=User::where('email','new@example.test')->firstOrFail();
        $this->assertSame('New Company',$admin->company->name);
        $data['email']='second@example.test';
        $this->post('/super-admin/admins',$data+['company_id'=>$admin->company_id])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseCount('companies',1);
    }
}
