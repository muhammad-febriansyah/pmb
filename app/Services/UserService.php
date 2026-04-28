<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserService
{
    public function query(): Builder
    {
        return User::query()
            ->with(['roles:id,name'])
            ->select(['id', 'username', 'name', 'email', 'no_telp', 'block', 'created_at']);
    }

    public function rolesForSelect(): \Illuminate\Support\Collection
    {
        return Role::where('guard_name', 'web')->orderBy('name')->get(['id', 'name']);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'username' => $data['username'],
                'name' => $data['name'],
                'email' => $data['email'],
                'no_telp' => $data['no_telp'] ?? null,
                'bio' => $data['bio'] ?? null,
                'password' => Hash::make($data['password']),
                'block' => $data['block'] ?? false,
            ]);

            if (! empty($data['roles'])) {
                $user->syncRoles($data['roles']);
            }

            return $user;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data) {
            $user->fill([
                'username' => $data['username'],
                'name' => $data['name'],
                'email' => $data['email'],
                'no_telp' => $data['no_telp'] ?? null,
                'bio' => $data['bio'] ?? null,
                'block' => $data['block'] ?? false,
            ]);

            if (! empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }

            $user->save();
            $user->syncRoles($data['roles'] ?? []);

            return $user->fresh('roles');
        });
    }

    public function delete(User $user): void
    {
        if ($user->hasRole('superadmin') && User::role('superadmin')->count() <= 1) {
            abort(422, 'Tidak bisa menghapus superadmin terakhir.');
        }

        $user->delete();
    }

    public function toggleBlock(User $user): User
    {
        $user->block = ! $user->block;
        $user->save();

        return $user;
    }
}
