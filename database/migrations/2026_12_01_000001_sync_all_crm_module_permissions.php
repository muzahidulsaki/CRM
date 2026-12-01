<?php

use App\Support\PermissionCatalog;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        PermissionCatalog::syncPermissions();
        PermissionCatalog::syncNewDefaultsForExistingRoles();
    }

    public function down(): void
    {
        // Keep existing permission rows intact on rollback to avoid breaking custom role assignments.
    }
};
