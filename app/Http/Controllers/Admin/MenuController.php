<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MenuRequest;
use App\Models\Menu;
use App\Models\MenuGroup;
use App\Services\MenuService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

class MenuController extends Controller
{
    public function __construct(private readonly MenuService $menuService) {}

    public function index(Request $request)
    {
        $groups = MenuGroup::orderBy('id')->get();
        $activeGroup = $groups->firstWhere('slug', $request->input('group', 'admin')) ?? $groups->first();

        $tree = Menu::with('descendants')
            ->where('group_id', $activeGroup?->id)
            ->whereNull('parent_id')
            ->orderBy('position')
            ->get();

        return view('admin.menu.index', [
            'groups' => $groups,
            'activeGroup' => $activeGroup,
            'tree' => $tree,
            'permissions' => Permission::orderBy('name')->pluck('name'),
            'menusFlat' => Menu::where('group_id', $activeGroup?->id)->orderBy('parent_id')->orderBy('position')->get(['id', 'parent_id', 'title']),
        ]);
    }

    public function show(Menu $menu): JsonResponse
    {
        return response()->json(['ok' => true, 'data' => $menu]);
    }

    public function store(MenuRequest $request): JsonResponse
    {
        $menu = Menu::create($request->validated() + [
            'position' => $request->input('position', $this->nextPosition($request->input('group_id'), $request->input('parent_id'))),
        ]);

        $this->menuService->flushCache();

        return response()->json(['ok' => true, 'message' => 'Menu dibuat.', 'data' => $menu]);
    }

    public function update(MenuRequest $request, Menu $menu): JsonResponse
    {
        $menu->update($request->validated());
        $this->menuService->flushCache();

        return response()->json(['ok' => true, 'message' => 'Menu diperbarui.']);
    }

    public function destroy(Menu $menu): JsonResponse
    {
        $menu->delete();
        $this->menuService->flushCache();

        return response()->json(['ok' => true, 'message' => 'Menu dihapus.']);
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array'],
            'items.*.id' => ['required', 'integer', 'exists:menus,id'],
            'items.*.parent_id' => ['nullable', 'integer', 'exists:menus,id'],
            'items.*.position' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($data) {
            foreach ($data['items'] as $item) {
                Menu::where('id', $item['id'])->update([
                    'parent_id' => $item['parent_id'] ?? null,
                    'position' => $item['position'],
                ]);
            }
        });

        $this->menuService->flushCache();

        return response()->json(['ok' => true, 'message' => 'Urutan menu disimpan.']);
    }

    private function nextPosition(int $groupId, ?int $parentId): int
    {
        return Menu::where('group_id', $groupId)
            ->where('parent_id', $parentId)
            ->max('position') + 1;
    }
}
