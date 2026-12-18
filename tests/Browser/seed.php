<?php

// Sample people for check.mjs. Run by run.sh against the test database only.

use App\Models\User;
use App\Modules\Identity\Actions\InviteStaff;
use App\Modules\Identity\Enums\Role;
use App\Modules\Institutions\Models\Institution;
use App\Modules\Providers\Models\Organisation;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/../../vendor/autoload.php';
(require __DIR__.'/../../bootstrap/app.php')->make(Kernel::class)->bootstrap();

if (! app()->environment('testing') || DB::connection()->getDatabaseName() !== 'campusstay_test') {
    exit("Refusing to run outside the test database.\n");
}

$organisation = Organisation::factory()->create(['name' => 'Mutasa and Daughters Student Residences, Mount Pleasant']);
$institution = Institution::factory()->create(['name' => 'Example University']);

User::factory()->student()->create(['name' => 'Tariro Student', 'email' => 'student@example.com']);
$owner = User::factory()->withRole(Role::OrgOwner, $organisation)->create(['name' => 'Nyasha Owner', 'email' => 'owner@example.com']);
User::factory()->withRole(Role::OrgStaff, $organisation)->create(['name' => 'Tatenda Nyamukapa-Chikwanha', 'email' => 'tatenda.nyamukapa-chikwanha@residences.example.com']);
User::factory()->withRole(Role::InstAdmin, $institution)->create(['name' => 'Institution Admin', 'email' => 'institution@example.com']);
User::factory()->create(['name' => 'Nobody Yet', 'email' => 'empty@example.com']);
User::factory()->unverified()->create(['name' => 'New Person', 'email' => 'unverified@example.com']);
User::factory()->admin()->create(['name' => 'Platform Admin', 'email' => 'admin@example.com']);
app(InviteStaff::class)($organisation, 'invited@example.com', Role::OrgManager, $owner);

echo json_encode([
    'organisation' => "/workspaces/organisation/{$organisation->public_id}",
    'institution' => "/workspaces/institution/{$institution->public_id}",
]);
