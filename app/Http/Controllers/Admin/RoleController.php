<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RoleRequest;
use App\Services\RoleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{
    public function __construct(private readonly RoleService $service) {}

    public function index()
    {
        return view('admin.role.index');
    }

    public function create()
    {
        return view('admin.role.form', [
            'groupedPermissions' => $this->service->groupedPermissions(),
            'role' => null,
            'isEdit' => false,
        ]);
    }

    public function edit(Role $role)
    {
        return view('admin.role.form', [
            'groupedPermissions' => $this->service->groupedPermissions(),
            'role' => $role->load('permissions'),
            'isEdit' => true,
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

    public function store(RoleRequest $request): RedirectResponse
    {
        $role = $this->service->create($request->validated());

        return redirect()->route('admin.role.index')
            ->with('success', "Role {$role->name} berhasil dibuat.");
    }

    public function update(RoleRequest $request, Role $role): RedirectResponse
    {
        $this->service->update($role, $request->validated());

        return redirect()->route('admin.role.index')
            ->with('success', "Role {$role->name} berhasil diperbarui.");
    }

    public function destroy(Role $role)
    {
        $this->service->delete($role);

        return response()->json([
            'ok' => true,
            'message' => "Role {$role->name} dihapus.",
        ]);
    }
}
