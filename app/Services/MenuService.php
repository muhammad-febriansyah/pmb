<?php

namespace App\Services;

use App\Models\Menu;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Collection;

class MenuService
{
    public function forUser(?Authenticatable $user, string $groupSlug = 'admin'): Collection
    {
        $menus = Menu::query()
            ->with('descendants')
            ->whereHas('group', fn ($q) => $q->where('slug', $groupSlug))
            ->whereNull('parent_id')
            ->where('active', true)
            ->orderBy('position')
            ->get();

        return $this->filterByPermission($menus, $user);
    }

    public function flushCache(): void
    {
        // No-op for now; cache will be re-introduced in production phase.
    }

    private function filterByPermission(Collection $menus, ?Authenticatable $user): Collection
    {
        return $menus
            ->map(function (Menu $menu) use ($user) {
                if ($menu->relationLoaded('descendants')) {
                    $menu->setRelation(
                        'descendants',
                        $this->filterByPermission(collect($menu->descendants), $user)
                    );
                }

                return $menu;
            })
            ->filter(fn (Menu $menu) => $this->canSee($menu, $user))
            ->values();
    }

    private function canSee(Menu $menu, ?Authenticatable $user): bool
    {
        if (! $menu->permission_name) {
            return true;
        }

        if (! $user) {
            return false;
        }

        return $user->can($menu->permission_name);
    }

}
