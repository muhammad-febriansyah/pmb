<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function __construct(private readonly UserService $service) {}

    public function index()
    {
        return view('admin.user.index', [
            'roles' => $this->service->rolesForSelect(),
        ]);
    }

    public function datatable()
    {
        return DataTables::eloquent($this->service->query())
            ->addColumn('roles_label', fn (User $u) => $u->roles->pluck('name')->implode(', '))
            ->addColumn('block_label', fn (User $u) => $u->block
                ? '<span class="badge badge-danger">Diblokir</span>'
                : '<span class="badge badge-success">Aktif</span>')
            ->addColumn('action', fn (User $u) => view('admin.user.partials.action', ['row' => $u])->render())
            ->editColumn('created_at', fn (User $u) => $u->created_at?->format('d M Y'))
            ->rawColumns(['action', 'block_label'])
            ->toJson();
    }

    public function show(User $user): JsonResponse
    {
        return response()->json([
            'ok' => true,
            'data' => [
                'id' => $user->id,
                'username' => $user->username,
                'name' => $user->name,
                'email' => $user->email,
                'no_telp' => $user->no_telp,
                'bio' => $user->bio,
                'block' => $user->block,
                'roles' => $user->roles->pluck('name'),
            ],
        ]);
    }

    public function store(UserRequest $request): JsonResponse
    {
        $user = $this->service->create($request->validated());

        return response()->json([
            'ok' => true,
            'message' => "User {$user->username} berhasil dibuat.",
        ]);
    }

    public function update(UserRequest $request, User $user): JsonResponse
    {
        $this->service->update($user, $request->validated());

        return response()->json([
            'ok' => true,
            'message' => "User {$user->username} berhasil diperbarui.",
        ]);
    }

    public function destroy(User $user): JsonResponse
    {
        $this->service->delete($user);

        return response()->json([
            'ok' => true,
            'message' => "User {$user->username} dihapus.",
        ]);
    }

    public function toggleBlock(User $user): JsonResponse
    {
        $user = $this->service->toggleBlock($user);

        return response()->json([
            'ok' => true,
            'message' => $user->block ? 'User diblokir.' : 'User diaktifkan.',
        ]);
    }
}
