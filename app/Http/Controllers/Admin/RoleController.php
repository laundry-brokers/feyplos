<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\roles\StoreRolesRequest;
use App\Http\Requests\Admin\roles\FindByIdRolesRequest;

class RoleController extends Controller
{
    protected $model;

    public function __construct(Role $model)
    {
        $this->model = $model; 
    }

    public function index()
    {
        $roles = $this->model::all();

        return view('admin.role.index', compact('roles'));
    }

    public function create()
    {
        return view('admin.role.create');
    }

    public function store(StoreRolesRequest $request)
    {
        $params = $request->validated();

        $role = $this->model->create([
            'name'       => $params['name'],
            'guard_name' => 'web'
        ]);

        if($role) {
            return redirect()->route('admin.role.index')->with('success', 'Se creó correctamente el rol.');
        }
    }

    public function edit($id) {
        $role = $this->model::find($id);

        return view('admin.role.edit', compact('role'));
    }

    public function update(StoreRolesRequest $request)
    {
        $params = $request->validated();

        $role_update = $this->model::where('id', $params['id'])->update([
            'name'       => $params['name'],
            'guard_name' => 'web'
        ]);

        if($role_update) {
            return redirect()->route('admin.role.index')->with('success', 'Se actualizo correctamente el rol de usuario.');
        }
    }

    public function delete(FindByIdRolesRequest $request) 
    {
        $params = $request->validated();

        $role_delete = $this->model::where('id', $params['id'])->delete();

        if($role_delete) {
            return redirect()->route('admin.role.index')->with('success', 'Se elimino correctamente el rol de usuario.');
        }
    }
}
