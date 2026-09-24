<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompanySetupTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test admin registration redirects to company setup and sets status to pending_setup.
     */
    public function test_admin_registration_redirects_to_company_setup()
    {
        $response = $this->post('/register', [
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'phone_number' => '0123456789',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/company-setup');

        $this->assertDatabaseHas('users', [
            'email' => 'admin@test.com',
            'role' => 'admin',
            'status' => 'pending_setup',
            'company_id' => null,
        ]);
    }

    /**
     * Test that guests cannot access the company setup page.
     */
    public function test_guest_cannot_access_company_setup()
    {
        $response = $this->get('/company-setup');
        $response->assertRedirect('/login');
    }

    /**
     * Test that only admins with pending_setup status can access company setup.
     */
    public function test_staff_and_admins_with_a_company_cannot_access_company_setup()
    {
        // 1. Staff cannot access
        $staff = User::factory()->create([
            'role' => 'staff',
            'status' => 'approved',
        ]);
        $response = $this->actingAs($staff)->get('/company-setup');
        $response->assertRedirect('/');

        // 2. Approved Admin cannot access
        $approvedAdmin = User::factory()->create([
            'role' => 'admin',
            'status' => 'approved',
            'company_id' => Company::create(['name' => 'Existing company'])->id,
        ]);
        $response = $this->actingAs($approvedAdmin)->get('/company-setup');
        $response->assertRedirect('/');

        // 3. Pending Setup Admin can access
        $pendingSetupAdmin = User::factory()->create([
            'role' => 'admin',
            'status' => 'pending_setup',
        ]);
        $response = $this->actingAs($pendingSetupAdmin)->get('/company-setup');
        $response->assertStatus(200);
        $response->assertSee('Set Up Your Company');
    }

    /**
     * Test submitting the company setup form.
     */
    public function test_submitting_company_setup_creates_company_and_sets_user_pending()
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'pending_setup',
            'company_id' => null,
        ]);

        Storage::fake('public');

        $ssmFile = UploadedFile::fake()->create('ssm_cert.pdf', 100);
        $licenseFile = UploadedFile::fake()->create('license.pdf', 100);
        $taxFile = UploadedFile::fake()->create('tax.pdf', 100);

        $response = $this->actingAs($admin)->post('/company-setup', [
            'company_name' => 'Green Earth Trash Co',
            'registration_number' => 'SSM-12345-X',
            'company_phone' => '03-99887766',
            'company_email' => 'contact@greenearth.com',
            'company_address' => '123 Eco Industrial Park, Kuala Lumpur',
            'ssm_certificate' => $ssmFile,
            'business_license' => $licenseFile,
            'tax_document' => $taxFile,
        ]);

        $this->assertDatabaseHas('companies', [
            'name' => 'Green Earth Trash Co',
            'registration_number' => 'SSM-12345-X',
            'phone' => '03-99887766',
            'email' => 'contact@greenearth.com',
            'address' => '123 Eco Industrial Park, Kuala Lumpur',
        ]);

        $company = Company::where('name', 'Green Earth Trash Co')->first();

        Storage::disk('public')->assertExists($company->ssm_certificate_path);
        Storage::disk('public')->assertExists($company->business_license_path);
        Storage::disk('public')->assertExists($company->tax_document_path);

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'company_id' => $company->id,
            'status' => 'pending',
        ]);

        $response->assertRedirect('/waiting-approval');
        $response->assertSessionHas('company_name', 'Green Earth Trash Co');

        // Verify the user was logged out
        $this->assertGuest();
    }
}
