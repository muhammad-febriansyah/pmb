<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RoleRequest;
use App\Services\RoleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{
    public function __construct(private readonly RoleService $service) {}

    public function index()
    {
        return view('admin.role.index', [
            'groupedPermissions' => $this->service->groupedPermissions(),
        ]);
    }

    public function datatable(Request $request)
    {
        return DataTables::eloquent($this->service->query())
            ->addColumn('action', fn (Role $row) => view('admin.role.partials.action', ['row' => $row])->render())
            ->editColumn('created_at', fn (Role $row) => $row->created_at?->format('d M Y'))
            ->rawColumns(['action'])
            ->toJson();
    }

    public function show(Role $role): JsonResponse
    {
        return response()->json([
            'ok' => true,
            'data' => [
                'id' => $role->id,
                'name' => $role->name,
                'permissions' => $role->permissions()->pluck('id'),
            ],
        ]);
    }

    public function store(RoleRequest $request): JsonResponse
    {
        $role = $this->service->create($request->validated());

        return response()->json([
            'ok' => true,
            'message' => "Role {$role->name} berhasil dibuat.",
            'data' => $role,
        ]);
    }

    public function update(RoleRequest $request, Role $role): JsonResponse
    {
        $this->service->update($role, $request->validated());

        return response()->json([
            'ok' => true,
            'message' => "Role {$role->name} berhasil diperbarui.",
        ]);
    }

    public function destroy(Role $role): JsonResponse
    {
        $this->service->delete($role);

        return response()->json([
            'ok' => true,
            'message' => "Role {$role->name} dihapus.",
        ]);
    }
}
