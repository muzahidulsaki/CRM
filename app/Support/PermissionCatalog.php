<?php

namespace App\Support;

use App\Models\Permission;
use App\Models\Role;

class PermissionCatalog
{
    /**
     * Ordered module keys and human-readable labels for the /roles UI.
     *
     * @return array<string, string>
     */
    public static function moduleLabels(): array
    {
        return [
            'dashboard' => 'Dashboard',
            'crm' => 'CRM & Sales',
            'orders' => 'Orders & Service Report',
            'ads' => 'Ads & Marketing',
            'projects' => 'Projects & Tasks',
            'team' => 'Team & Video Editors',
            'finance' => 'Finance & Accounting',
            'support' => 'Support & Helpdesk',
            'reports' => 'Business Reports & Analytics',
            'settings' => 'System Administration & Settings',
        ];
    }

    /**
     * Complete catalog of all CRM permissions organized by module.
     *
     * @return array<int, array{name: string, slug: string, module: string, description: string}>
     */
    public static function all(): array
    {
        return [
            // 1. Dashboard
            [
                'name' => 'View Central Dashboard',
                'slug' => 'dashboard.view',
                'module' => 'dashboard',
                'description' => 'Access the main CRM central dashboard and overview metrics.',
            ],

            // 2. CRM & Sales
            ['name' => 'View Leads', 'slug' => 'leads.view', 'module' => 'crm', 'description' => 'View leads list, details, and sales pipeline.'],
            ['name' => 'Create Leads', 'slug' => 'leads.create', 'module' => 'crm', 'description' => 'Add new leads and check duplicates.'],
            ['name' => 'Edit Leads', 'slug' => 'leads.edit', 'module' => 'crm', 'description' => 'Update lead details, status, and follow-ups.'],
            ['name' => 'Delete Leads', 'slug' => 'leads.delete', 'module' => 'crm', 'description' => 'Delete leads from the database.'],
            ['name' => 'Assign Leads', 'slug' => 'leads.assign', 'module' => 'crm', 'description' => 'Assign leads to sales representatives.'],
            ['name' => 'Convert Leads to Order', 'slug' => 'leads.convert', 'module' => 'crm', 'description' => 'Convert won leads into client orders.'],
            ['name' => 'View Customers', 'slug' => 'customers.view', 'module' => 'crm', 'description' => 'View Customer 360 profiles and history.'],
            ['name' => 'Manage Customers & Portal', 'slug' => 'customers.manage', 'module' => 'crm', 'description' => 'Create, edit, delete customers and manage client portal access.'],
            ['name' => 'Create Quotations', 'slug' => 'quotations.create', 'module' => 'crm', 'description' => 'Create and send client quotations.'],
            ['name' => 'Manage Quotations', 'slug' => 'quotations.manage', 'module' => 'crm', 'description' => 'Edit, update status, and delete quotations.'],

            // 3. Orders & Service Report
            ['name' => 'View Client Orders', 'slug' => 'orders.view', 'module' => 'orders', 'description' => 'View client orders list and order details.'],
            ['name' => 'Create Client Orders', 'slug' => 'orders.create', 'module' => 'orders', 'description' => 'Create new client orders.'],
            ['name' => 'Edit Client Orders', 'slug' => 'orders.edit', 'module' => 'orders', 'description' => 'Edit order information, credentials, and initialize projects.'],
            ['name' => 'Delete Client Orders', 'slug' => 'orders.delete', 'module' => 'orders', 'description' => 'Delete orders from the system.'],
            ['name' => 'Update Order Status', 'slug' => 'orders.status', 'module' => 'orders', 'description' => 'Change order delivery/workflow statuses.'],
            ['name' => 'Record Order Refund', 'slug' => 'orders.refund', 'module' => 'orders', 'description' => 'Record refunds on client orders.'],
            ['name' => 'View Service Report (Order Matrix)', 'slug' => 'orders.report', 'module' => 'orders', 'description' => 'Access the Service / Order matrix report.'],

            // 4. Ads & Marketing
            ['name' => 'View Our Ads Report', 'slug' => 'our_ads.view', 'module' => 'ads', 'description' => 'View internal company ads spend & performance reports.'],
            ['name' => 'Manage Our Ads Report', 'slug' => 'our_ads.manage', 'module' => 'ads', 'description' => 'Create, edit, and delete company ads entries.'],
            ['name' => 'View Client Ads Reports', 'slug' => 'ads_reports.view', 'module' => 'ads', 'description' => 'View client ads campaign tracking reports.'],
            ['name' => 'Manage Client Ads Reports', 'slug' => 'ads_reports.manage', 'module' => 'ads', 'description' => 'Create, edit, toggle, and delete client ads campaign reports.'],

            // 5. Projects & Tasks
            ['name' => 'View Projects', 'slug' => 'projects.view', 'module' => 'projects', 'description' => 'View active projects and workspaces.'],
            ['name' => 'Manage Projects', 'slug' => 'projects.manage', 'module' => 'projects', 'description' => 'Create, edit, update status, and delete projects.'],
            ['name' => 'View Tasks & Kanban', 'slug' => 'tasks.view', 'module' => 'projects', 'description' => 'View tasks list and QA Kanban board.'],
            ['name' => 'Manage Tasks', 'slug' => 'tasks.manage', 'module' => 'projects', 'description' => 'Create, assign, edit, and delete tasks.'],
            ['name' => 'Perform QA Review', 'slug' => 'tasks.qa', 'module' => 'projects', 'description' => 'Review and approve/reject submitted task work.'],

            // 6. Team & Video Editors
            ['name' => 'View Employees', 'slug' => 'employees.view', 'module' => 'team', 'description' => 'View team directory and employee profiles.'],
            ['name' => 'Manage Employees', 'slug' => 'employees.manage', 'module' => 'team', 'description' => 'Add, update, and remove team employees.'],
            ['name' => 'View Employee Reports', 'slug' => 'daily_reports.view', 'module' => 'team', 'description' => 'View employee daily accountability reports.'],
            ['name' => 'Submit & Manage Daily Reports', 'slug' => 'daily_reports.manage', 'module' => 'team', 'description' => 'Submit, edit, and delete daily work reports.'],
            ['name' => 'Feedback on Daily Reports', 'slug' => 'daily_reports.feedback', 'module' => 'team', 'description' => 'Post manager feedback on employee daily reports.'],
            ['name' => 'Log Work Hours', 'slug' => 'work_logs.create', 'module' => 'team', 'description' => 'Log and view work hour entries.'],
            ['name' => 'Approve Worklogs', 'slug' => 'work_logs.approve', 'module' => 'team', 'description' => 'Approve team member work logs.'],
            ['name' => 'View Video Billing', 'slug' => 'video_billing.view', 'module' => 'team', 'description' => 'View per-second video billing records.'],
            ['name' => 'Manage Video Billing', 'slug' => 'video_billing.manage', 'module' => 'team', 'description' => 'Create, edit, and approve video billing entries.'],
            ['name' => 'View Video Editors', 'slug' => 'video_editors.view', 'module' => 'team', 'description' => 'View video editors directory and profiles.'],
            ['name' => 'Manage Video Editors', 'slug' => 'video_editors.manage', 'module' => 'team', 'description' => 'Create, edit, and delete video editor profiles.'],
            ['name' => 'View Video Editor Ledger', 'slug' => 'video_editor_ledger.view', 'module' => 'team', 'description' => 'View video editor financial ledgers and statements.'],
            ['name' => 'Record Video Editor Payment', 'slug' => 'video_editor_ledger.payment', 'module' => 'team', 'description' => 'Record payouts and adjustments in video editor ledgers.'],
            ['name' => 'Manage Team Payout Vouchers', 'slug' => 'payouts.manage', 'module' => 'team', 'description' => 'Generate and manage employee payout vouchers.'],

            // 7. Finance & Accounting
            ['name' => 'View Client Invoices', 'slug' => 'invoices.view', 'module' => 'finance', 'description' => 'View client invoices.'],
            ['name' => 'Manage Client Invoices', 'slug' => 'invoices.manage', 'module' => 'finance', 'description' => 'Create, edit, and delete client invoices.'],
            ['name' => 'View Total Collection (Payments)', 'slug' => 'payments.view', 'module' => 'finance', 'description' => 'View client collections and money receipts.'],
            ['name' => 'Record Client Payments', 'slug' => 'payments.record', 'module' => 'finance', 'description' => 'Record new client payments and order collections.'],
            ['name' => 'Delete Client Payments', 'slug' => 'payments.delete', 'module' => 'finance', 'description' => 'Delete recorded client payment entries.'],
            ['name' => 'View Others Income', 'slug' => 'other_incomes.view', 'module' => 'finance', 'description' => 'View non-order miscellaneous income entries.'],
            ['name' => 'Manage Others Income', 'slug' => 'other_incomes.manage', 'module' => 'finance', 'description' => 'Add, edit, and delete other income records.'],
            ['name' => 'View Total Expenses', 'slug' => 'expenses.view', 'module' => 'finance', 'description' => 'View business expense entries.'],
            ['name' => 'Manage Expenses', 'slug' => 'expenses.manage', 'module' => 'finance', 'description' => 'Create, edit, and delete expenses.'],
            ['name' => 'Manage Hosting & Renewals', 'slug' => 'renewals.manage', 'module' => 'finance', 'description' => 'Manage recurring hosting and service renewals.'],
            ['name' => 'View Net Profit Report', 'slug' => 'net_profit.view', 'module' => 'finance', 'description' => 'Access Net Profit Report & financial breakdown.'],
            ['name' => 'View Financial Dashboard & Reports', 'slug' => 'reports.financial', 'module' => 'finance', 'description' => 'Access Financial Dashboard (P&L) and finance reports.'],

            // 8. Support & Helpdesk
            ['name' => 'View Support Tickets', 'slug' => 'tickets.view', 'module' => 'support', 'description' => 'View internal and client support tickets.'],
            ['name' => 'Manage Support Tickets', 'slug' => 'tickets.manage', 'module' => 'support', 'description' => 'Assign, update status, and manage support tickets.'],
            ['name' => 'Resolve Support Tickets', 'slug' => 'tickets.resolve', 'module' => 'support', 'description' => 'Reply to and resolve support tickets.'],

            // 9. Business Reports & Analytics
            ['name' => 'View Central Business Reports', 'slug' => 'reports.view', 'module' => 'reports', 'description' => 'Access central business reports hub.'],
            ['name' => 'View Sales Performance Report', 'slug' => 'reports.sales', 'module' => 'reports', 'description' => 'Access sales performance analytics.'],
            ['name' => 'View Production Report', 'slug' => 'reports.production', 'module' => 'reports', 'description' => 'Access video and team production analytics.'],
            ['name' => 'View Support Analytics Report', 'slug' => 'reports.support', 'module' => 'reports', 'description' => 'Access support performance report.'],
            ['name' => 'Export Reports', 'slug' => 'reports.export', 'module' => 'reports', 'description' => 'Export CRM reports to downloadable formats.'],

            // 10. System Administration & Settings
            ['name' => 'View Notifications', 'slug' => 'notifications.view', 'module' => 'settings', 'description' => 'View and mark CRM notifications as read.'],
            ['name' => 'Manage User Accounts', 'slug' => 'users.manage', 'module' => 'settings', 'description' => 'Create and manage staff user accounts and roles.'],
            ['name' => 'Manage Roles & Permissions', 'slug' => 'roles.manage', 'module' => 'settings', 'description' => 'Configure role-based permissions in /roles.'],
            ['name' => 'Manage System Settings', 'slug' => 'settings.manage', 'module' => 'settings', 'description' => 'Update global CRM system settings.'],
            ['name' => 'Manage Automation & APIs', 'slug' => 'automation.manage', 'module' => 'settings', 'description' => 'Manage API tokens, webhooks, and reminder automations.'],
            ['name' => 'Manage Database Backups', 'slug' => 'backups.manage', 'module' => 'settings', 'description' => 'Create, download, and delete system backups.'],
        ];
    }

    /**
     * Upsert every permission in the catalog, preserving existing IDs and assignments.
     *
     * @return array<string, Permission>
     */
    public static function syncPermissions(): array
    {
        $models = [];
        foreach (self::all() as $item) {
            $models[$item['slug']] = Permission::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'module' => $item['module'],
                    'description' => $item['description'],
                ]
            );
        }

        return $models;
    }

    /**
     * Default role-to-permission slug mapping used on fresh seeding.
     *
     * @return array<string, array<int, string>>
     */
    public static function defaultRolePermissions(): array
    {
        return [
            'sales_manager' => [
                'dashboard.view', 'notifications.view',
                'leads.view', 'leads.create', 'leads.edit', 'leads.assign', 'leads.convert',
                'customers.view', 'customers.manage',
                'quotations.create', 'quotations.manage',
                'orders.view', 'orders.create', 'orders.edit', 'orders.status', 'orders.report',
                'our_ads.view', 'our_ads.manage', 'ads_reports.view', 'ads_reports.manage',
                'daily_reports.view', 'daily_reports.manage',
                'payments.view', 'payments.record', 'invoices.view', 'reports.financial',
                'reports.view', 'reports.sales',
            ],
            'project_manager' => [
                'dashboard.view', 'notifications.view',
                'orders.view', 'orders.edit', 'orders.status', 'orders.report',
                'projects.view', 'projects.manage',
                'tasks.view', 'tasks.manage', 'tasks.qa',
                'employees.view', 'daily_reports.view', 'daily_reports.manage', 'daily_reports.feedback',
                'work_logs.create', 'work_logs.approve',
                'video_billing.view', 'video_billing.manage',
                'video_editors.view', 'video_editors.manage',
                'video_editor_ledger.view', 'video_editor_ledger.payment',
                'payouts.manage', 'reports.financial',
                'tickets.view', 'tickets.manage', 'tickets.resolve',
                'reports.view', 'reports.production', 'reports.support',
            ],
            'web_developer' => [
                'dashboard.view', 'notifications.view',
                'projects.view', 'tasks.view', 'work_logs.create',
                'daily_reports.view', 'daily_reports.manage',
                'tickets.view', 'tickets.resolve',
            ],
            'mobile_app_developer' => [
                'dashboard.view', 'notifications.view',
                'projects.view', 'tasks.view', 'work_logs.create',
                'daily_reports.view', 'daily_reports.manage',
                'tickets.view', 'tickets.resolve',
            ],
            'video_editor' => [
                'dashboard.view', 'notifications.view',
                'tasks.view', 'work_logs.create', 'video_billing.view',
                'daily_reports.view', 'daily_reports.manage',
                'video_editors.view', 'video_editor_ledger.view',
            ],
            'graphics_designer' => [
                'dashboard.view', 'notifications.view',
                'tasks.view', 'work_logs.create',
                'daily_reports.view', 'daily_reports.manage',
            ],
            'operator' => [
                'dashboard.view', 'notifications.view',
                'leads.view', 'leads.create', 'customers.view',
                'orders.view', 'daily_reports.view', 'daily_reports.manage',
                'tickets.view',
            ],
        ];
    }

    /**
     * Sync full default role permissions (used by FoundationSeeder).
     *
     * @param array<string, Role> $roleModels
     */
    public static function syncDefaultRolePermissions(array $roleModels): void
    {
        if (isset($roleModels['admin'])) {
            $roleModels['admin']->permissions()->sync(Permission::pluck('id'));
        }

        foreach (self::defaultRolePermissions() as $slug => $permSlugs) {
            if (isset($roleModels[$slug])) {
                $roleModels[$slug]->permissions()->sync(
                    Permission::whereIn('slug', $permSlugs)->pluck('id')
                );
            }
        }
    }

    /**
     * Attach only newly introduced default permissions to existing roles
     * without removing any custom permissions already configured by an admin.
     */
    public static function syncNewDefaultsForExistingRoles(): void
    {
        $allPermissionIds = Permission::pluck('id', 'slug');

        // Admin always keeps every permission
        $admin = Role::where('slug', 'admin')->first();
        if ($admin) {
            $admin->permissions()->syncWithoutDetaching($allPermissionIds->values()->all());
        }

        $legacySlugs = [
            'leads.view', 'leads.create', 'leads.edit', 'leads.delete', 'leads.assign',
            'customers.view', 'customers.manage', 'quotations.create', 'quotations.manage',
            'orders.view', 'orders.create', 'projects.view', 'projects.manage',
            'tasks.view', 'tasks.manage', 'tasks.qa', 'employees.view', 'employees.manage',
            'work_logs.create', 'video_billing.view', 'video_billing.manage',
            'tickets.view', 'tickets.manage', 'tickets.resolve',
            'payments.view', 'payments.record', 'expenses.manage', 'renewals.manage',
            'reports.financial', 'settings.manage',
        ];

        $defaults = self::defaultRolePermissions();

        foreach (Role::where('slug', '!=', 'client')->get() as $role) {
            if ($role->slug === 'admin') {
                continue;
            }

            // Every staff role gets dashboard & notifications access so existing logins don't break
            $toAttach = ['dashboard.view', 'notifications.view'];

            if (isset($defaults[$role->slug])) {
                foreach ($defaults[$role->slug] as $permSlug) {
                    if (!in_array($permSlug, $legacySlugs, true)) {
                        $toAttach[] = $permSlug;
                    }
                }
            }

            $ids = $allPermissionIds->only($toAttach)->values()->all();
            if (!empty($ids)) {
                $role->permissions()->syncWithoutDetaching($ids);
            }
        }
    }
}
