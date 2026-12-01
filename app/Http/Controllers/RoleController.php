<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use App\Support\PermissionCatalog;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $roles = Role::with('permissions', 'users')->get();
        $moduleLabels = PermissionCatalog::moduleLabels();
        $grouped = Permission::orderBy('id')->get()->groupBy('module');

        // Keep modules in canonical CRM order; append any unexpected custom modules at the end.
        $permissions = collect();
        foreach (array_keys($moduleLabels) as $moduleKey) {
            if ($grouped->has($moduleKey)) {
                $permissions->put($moduleKey, $grouped->get($moduleKey));
            }
        }
        foreach ($grouped as $moduleKey => $items) {
            if (!$permissions->has($moduleKey)) {
                $permissions->put($moduleKey, $items);
            }
        }

        $activeRoleId = (int) ($request->query('role') ?: session('active_role_id') ?: ($roles->first()?->id ?? 0));

        return view('roles.index', compact('roles', 'permissions', 'moduleLabels', 'activeRoleId'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        $role->permissions()->sync($request->permissions ?? []);

        return redirect()
            ->route('roles.index', ['role' => $role->id])
            ->with('active_role_id', $role->id)
            ->with('success', "Role '{$role->name}' updated successfully.");
    }
}
