<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Support\PermissionCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FoundationSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        $roles = [
            ['name' => 'Admin', 'slug' => 'admin', 'description' => 'Full system access and control.'],
            ['name' => 'Marketing & Sales Manager', 'slug' => 'sales_manager', 'description' => 'Manages leads, follow-ups, quotations, sales, and customers.'],
            ['name' => 'Project Manager', 'slug' => 'project_manager', 'description' => 'Manages orders, projects, tasks, team allocation, QA and delivery.'],
            ['name' => 'Web Developer', 'slug' => 'web_developer', 'description' => 'Works on assigned web projects, tasks, submits work logs and fixes tickets.'],
            ['name' => 'Mobile App Developer', 'slug' => 'mobile_app_developer', 'description' => 'Works on assigned mobile app projects, tasks, and work logs.'],
            ['name' => 'Video Editor', 'slug' => 'video_editor', 'description' => 'Handles video production, tracks duration in seconds, logs and submissions.'],
            ['name' => 'Graphics Designer', 'slug' => 'graphics_designer', 'description' => 'Handles creative branding, UI/UX, and graphic design tasks.'],
            ['name' => 'Operator', 'slug' => 'operator', 'description' => 'General data entry, lead logging, and customer support assistance.'],
        ];

        $roleModels = [];
        foreach ($roles as $r) {
            $roleModels[$r['slug']] = Role::updateOrCreate(['slug' => $r['slug']], $r);
        }

        // 2. Permissions (single source of truth in PermissionCatalog)
        PermissionCatalog::syncPermissions();

        // 3. Attach default permissions to roles
        PermissionCatalog::syncDefaultRolePermissions($roleModels);

        // 4. Default Admin User
        User::updateOrCreate(
            ['email' => 'admin@projuktisheba.com'],
            [
                'name' => 'Projukti Sheba Admin',
                'role_id' => $roleModels['admin']->id,
                'phone' => '+8801700000000',
                'password' => Hash::make('password123'),
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // 5. Default Settings
        $defaultSettings = [
            ['key' => 'company_name', 'value' => 'Projukti Sheba', 'group' => 'company', 'type' => 'string', 'description' => 'Company Name'],
            ['key' => 'company_phone', 'value' => '+8801700000000', 'group' => 'company', 'type' => 'string', 'description' => 'Primary Phone'],
            ['key' => 'company_email', 'value' => 'info@projuktisheba.com', 'group' => 'company', 'type' => 'string', 'description' => 'Primary Email'],
            ['key' => 'currency_symbol', 'value' => 'BDT', 'group' => 'general', 'type' => 'string', 'description' => 'Default Currency Symbol'],
            ['key' => 'currency_code', 'value' => 'BDT', 'group' => 'general', 'type' => 'string', 'description' => 'Default Currency Code'],
            ['key' => 'timezone', 'value' => 'Asia/Dhaka', 'group' => 'general', 'type' => 'string', 'description' => 'Application Timezone'],
            ['key' => 'default_video_rate_per_sec', 'value' => '8.00', 'group' => 'finance', 'type' => 'decimal', 'description' => 'Default rate per second for video editing in BDT'],
            ['key' => 'lead_sources', 'value' => json_encode(['Website Form', 'WhatsApp', 'Facebook/Instagram Ads', 'Google Maps', 'Google Search', 'YouTube', 'LinkedIn', 'Referral', 'Manual Entry']), 'group' => 'crm', 'type' => 'json', 'description' => 'Available lead sources'],
            ['key' => 'service_categories', 'value' => json_encode(['Software Development', 'Website Development', 'Creative & Video Editing', 'Graphics Design', 'Digital Marketing', 'SMO & SMM', 'Ads Campaign', 'Others']), 'group' => 'sales', 'type' => 'json', 'description' => 'Main service categories'],
            ['key' => 'payment_methods', 'value' => json_encode(['Cash', 'Bank Transfer', 'bKash', 'Nagad', 'Rocket', 'Card/Online']), 'group' => 'finance', 'type' => 'json', 'description' => 'Supported payment channels'],
        ];

        foreach ($defaultSettings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], $s);
        }
    }
}
