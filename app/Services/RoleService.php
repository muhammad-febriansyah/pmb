<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleService
{
    public function query(): Builder
    {
        return Role::query()
            ->where('guard_name', 'web')
            ->withCount('permissions')
            ->withCount(['users as users_count' => fn ($q) => $q]);
    }

    /**
     * Permission grouped by resource (kolom kiri) untuk UI checkbox grid.
     *
     * @return Collection<string, Collection<int, Permission>>
     */
    public function groupedPermissions(): Collection
    {
        return Permission::where('guard_name', 'web')
            ->orderBy('name')
            ->get()
            ->groupBy(fn (Permission $p) => explode('.', $p->name)[0]);
    }

    /**
     * @param  array{name: string, permissions?: array<int, int>}  $data
     */
    public function create(array $data): Role
    {
        return DB::transaction(function () use ($data) {
            $role = Role::create(['name' => $data['name'], 'guard_name' => 'web']);
            $role->syncPermissions($data['permissions'] ?? []);

            return $role;
        });
    }

    /**
     * @param  array{name: string, permissions?: array<int, int>}  $data
     */
    public function update(Role $role, array $data): Role
    {
        return DB::transaction(function () use ($role, $data) {
            $role->update(['name' => $data['name']]);
            $role->syncPermissions($data['permissions'] ?? []);

            return $role->fresh();
        });
    }

    public function delete(Role $role): void
    {
        if ($role->name === 'superadmin') {
            abort(422, 'Role superadmin tidak boleh dihapus.');
        }

        $role->delete();
    }
}
