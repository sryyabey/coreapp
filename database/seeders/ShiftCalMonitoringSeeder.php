<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class ShiftCalMonitoringSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [];
        foreach (['Device', 'Event', 'ShiftTemplate', 'WageSetting', 'CloudBackup', 'TemplateApplication', 'PartnerInvitation', 'PartnerLink', 'SharedPlan', 'NotificationPreference', 'PushDevice', 'PushOutbox', 'PushDelivery'] as $model) {
            foreach (['ViewAny', 'View'] as $action) {
                $permissions[] = Permission::findOrCreate($action.':'.$model, 'web');
            }
        }
        $role = Role::where('name', config('filament-shield.super_admin.name'))->where('guard_name', 'web')->first();
        if ($role) {
            $role->givePermissionTo($permissions);
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
