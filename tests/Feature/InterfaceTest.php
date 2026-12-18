<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Identity\Enums\Role;
use App\Modules\Institutions\Models\Institution;
use App\Modules\Providers\Models\Organisation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * What the server decides about the interface. Looks, keyboard use and phone
 * widths are checked in a browser: npm run check:pages.
 */
class InterfaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_members_can_open_their_workspace_and_outsiders_cannot(): void
    {
        $organisation = Organisation::factory()->create();
        $path = "/workspaces/organisation/{$organisation->public_id}";

        $this->get($path)->assertRedirect('/login');
        $this->actingAs(User::factory()->landlord()->create())->get($path)->assertNotFound();

        foreach ([Role::OrgOwner, Role::OrgManager, Role::OrgStaff] as $role) {
            $this->actingAs(User::factory()->withRole($role, $organisation)->create())
                ->get($path)->assertOk()->assertSee("Your role: {$role->label()}");
        }
    }

    public function test_the_staff_link_follows_the_permission(): void
    {
        $organisation = Organisation::factory()->create();
        $path = "/workspaces/organisation/{$organisation->public_id}";

        $this->actingAs(User::factory()->withRole(Role::OrgOwner, $organisation)->create())->get($path)->assertSee("{$path}/staff");
        $this->actingAs(User::factory()->withRole(Role::OrgStaff, $organisation)->create())->get($path)->assertDontSee("{$path}/staff");
    }

    public function test_each_portal_names_itself(): void
    {
        $institution = Institution::factory()->create();
        $admin = User::factory()->withRole(Role::InstAdmin, $institution)->create();

        $this->actingAs($admin)->get("/workspaces/institution/{$institution->public_id}")->assertSee('Institution')->assertDontSee('Provider');
        $this->actingAs(User::factory()->student()->create())->get('/student/dashboard')->assertSee('Student overview')->assertDontSee('Workspaces');
    }

    public function test_errors_show_a_branded_page(): void
    {
        $this->get('/missing')->assertNotFound()->assertSee('Page not found')->assertSee('CampusStay ZW');

        foreach ([403, 419, 429, 500, 503] as $status) {
            Route::get("/error-{$status}", fn () => abort($status));
            $this->get("/error-{$status}")->assertStatus($status)->assertSee('Go to the home page');
        }
    }

    public function test_the_contact_page_has_no_form_that_goes_nowhere(): void
    {
        $this->get('/contact')->assertOk()->assertDontSee('<form', false)->assertSee(config('campusstay.support.email'));
    }

    public function test_field_errors_are_tied_to_their_field_and_passwords_are_not_sent_back(): void
    {
        $this->from('/login')->followingRedirects()
            ->post('/login', ['email' => 'nobody@example.com', 'password' => 'typed-secret'])
            ->assertSee('aria-describedby="email-error"', false)
            ->assertSee('id="email-error"', false)
            ->assertSee('nobody@example.com')
            ->assertDontSee('typed-secret');
    }
}
