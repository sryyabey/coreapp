<?php

namespace Tests\Feature;

use App\Filament\Resources\Devices\Pages\ManageDevices;
use App\Models\App;
use App\Models\Device;
use App\Models\User;
use Database\Seeders\ShiftCalMonitoringSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ShiftCalMonitoringTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Filament::setCurrentPanel(Filament::getPanel('manage'));
    }

    public function test_all_monitors_render_records_and_enforce_read_only_permissions(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole(Role::findOrCreate('super_admin', 'web'));
        $this->seed(ShiftCalMonitoringSeeder::class);
        $this->actingAs($admin);
        $app = App::factory()->create();
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $base = ['app_id' => $app->id, 'user_id' => $owner->id, 'created_at' => now(), 'updated_at' => now()];
        $device = Device::factory()->create(['app_id' => $app->id, 'user_id' => $owner->id]);
        Livewire::test(ManageDevices::class)
            ->assertSuccessful()->assertCanSeeTableRecords([$device])
            ->searchTable($owner->email)->assertCanSeeTableRecords([$device])
            ->callTableAction('view', $device)->assertSee($owner->email);
        $outboxId = (string) Str::uuid();
        $connectionId = (string) Str::uuid();
        $deviceId = DB::table('devices')->insertGetId($base + ['installation_id' => (string) Str::uuid(), 'name' => 'iPhone', 'platform' => 'ios']);
        $fixtures = [
            'Event' => ['Events', 'events', ['id' => (string) Str::uuid(), 'type' => 'work', 'starts_at' => now(), 'ends_at' => now()->addHours(8), 'timezone' => 'Europe/Istanbul', 'color' => '#123456']],
            'ShiftTemplate' => ['ShiftTemplates', 'shift_templates', ['id' => (string) Str::uuid(), 'name' => 'Gündüz', 'type' => 'work', 'start_time' => '08:00', 'end_time' => '16:00', 'color' => '#123456']],
            'WageSetting' => ['WageSettings', 'wage_settings', ['id' => (string) Str::uuid()]],
            'CloudBackup' => ['CloudBackups', 'cloud_backups', ['revision' => 1, 'payload' => Crypt::encryptString(json_encode(['secret' => 'private-backup-payload']))]],
            'TemplateApplication' => ['TemplateApplications', 'template_applications', ['id' => (string) Str::uuid(), 'request_hash' => str_repeat('a', 64), 'receipt' => '{"secret":"private-receipt"}']],
            'PartnerInvitation' => ['PartnerInvitations', 'partner_invitations', ['code_hash' => str_repeat('b', 64), 'expires_at' => now()->addDay()]],
            'PartnerLink' => ['PartnerLinks', 'partner_links', ['partner_user_id' => $other->id, 'connection_id' => $connectionId]],
            'SharedPlan' => ['SharedPlans', 'shared_plans', ['id' => (string) Str::uuid(), 'proposer_id' => $owner->id, 'recipient_id' => $other->id, 'connection_id' => $connectionId, 'client_request_id' => (string) Str::uuid(), 'title' => 'Ortak plan', 'starts_at' => now(), 'ends_at' => now()->addHour(), 'timezone' => 'Europe/Istanbul']],
            'NotificationPreference' => ['NotificationPreferences', 'notification_preferences', []],
            'PushDevice' => ['PushDevices', 'push_devices', ['device_id' => $deviceId, 'token' => 'private-push-token', 'token_hash' => str_repeat('c', 64)]],
            'PushOutbox' => ['PushOutboxes', 'push_outbox', ['id' => $outboxId, 'event_key' => 'test-event', 'type' => 'work', 'due_at' => now(), 'expires_at' => now()->addHour()]],
            'PushDelivery' => ['PushDeliveries', 'push_deliveries', ['outbox_id' => $outboxId, 'push_device_id' => 1]],
        ];
        foreach ($fixtures as $modelName => [$plural, $table, $attributes]) {
            $data = $base + $attributes;
            if ($modelName === 'SharedPlan') {
                unset($data['user_id']);
            }
            if ($modelName === 'PushDelivery') {
                unset($data['user_id'], $data['app_id']);
                $data['push_device_id'] = DB::table('shiftcal_push_devices')->value('id');
            }
            DB::table('shiftcal_'.$table)->insert($data);
            $modelClass = 'App\\Models\\ShiftCal\\'.$modelName;
            $record = $modelClass::firstOrFail();
            $namespace = 'App\\Filament\\Resources\\ShiftCal\\'.$plural;
            $resource = $namespace.'\\'.$modelName.'Resource';
            $pageClass = $namespace.'\\Pages\\Manage'.$plural;
            $page = Livewire::test($pageClass)->assertSuccessful()->assertCanSeeTableRecords([$record]);
            $page->searchTable($owner->email)->assertCanSeeTableRecords([$record]);
            $page->resetTableFilters()->filterTable('user', $other->id)->assertCanNotSeeTableRecords([$record]);
            $page->resetTableFilters()->searchTable('')->filterTable('app', $app->id)->assertCanSeeTableRecords([$record]);
            $page->callTableAction('view', $record)->assertSee($owner->email)
                ->assertDontSee('private-backup-payload')->assertDontSee('private-receipt')->assertDontSee('private-push-token');
            $this->assertFalse($resource::canCreate());
            $this->assertFalse($resource::canEdit($record));
            $this->assertFalse($resource::canDelete($record));
            $this->assertFalse($resource::canDeleteAny());

            $panelUser = User::factory()->create();
            $panelUser->assignRole(Role::findOrCreate('panel_user', 'web'));
            $this->actingAs($panelUser);
            Livewire::test($pageClass)->assertForbidden();
            $panelUser->givePermissionTo(Permission::findOrCreate('ViewAny:'.$modelName, 'web'));
            $this->assertTrue($resource::canViewAny());
            $this->assertFalse($resource::canView($record));
            $panelUser->givePermissionTo(Permission::findOrCreate('View:'.$modelName, 'web'));
            $this->assertTrue($resource::canView($record));
            $this->actingAs($admin);
        }
    }
}
