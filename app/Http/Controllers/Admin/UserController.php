<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use App\Http\Requests\Admin\users\StoreUserRequest;
use App\Http\Requests\Admin\users\FindByIdUserRequest;
use App\Http\Requests\Admin\users\UpdatePermissionsRequest;

class UserController extends Controller
{
    protected $model;

    public function __construct(User $model)
    {
        $this->model = $model;
    }

    public function index()
    {
        $users = $this->model::all();

        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();

        return view('admin.user.create', compact('roles'));
    }

    public function permissions(User $user)
    {
        $permissions = Permission::all();

        return view('admin.user.permissions', [
            'selectedUser' => $user,
            'permissions' => $permissions
        ]);
    }

    public function update(UpdatePermissionsRequest $request, User $user)
    {
        $user->syncPermissions($request->permissions ?? []);

        return redirect()->route('admin.user.permissions', $user)->with('success', 'Permisos actualizados');
    }

    public function store(StoreUserRequest $request)
    {
        $params = $request->validated();

        $user = $this->model->create([
            'first_name' => $params['first_name'],
            'last_name'  => $params['last_name'],
            'email'      => $params['email'],
            'password'   => Hash::make($params['password']),
            'isActive'   => $params['isActive'],
        ]);

        if($user) {
            $user->assignRole($request->role);

            return redirect()->route('admin.user.index')->with('success', 'Se creó con éxito el usuario.');
        }
    }

    public function delete(FindByIdUserRequest $request)
    {
        $params = $request->validated();

        $user_delete = $this->model::where('id', $params['id'])->delete();

        if($user_delete) {
            return redirect()->route('admin.user.index')->with('success', 'Se elimino correctamente el usuario.');
        }
    }
}
