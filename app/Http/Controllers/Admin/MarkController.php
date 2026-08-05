<?php

namespace App\Http\Controllers\Admin;

use App\Models\Mark;
use App\Models\Product;
use App\Exports\MarksExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\marks\StoreMarkRequest;
use App\Http\Requests\Admin\marks\FindByIdMarkRequest;
use App\Http\Requests\Admin\marks\ImportExcelMarkRequest;
use App\Imports\MarksImport;

class MarkController extends Controller
{
    protected $model;

    public function __construct(Mark $model)
    {
        $this->model = $model;
    }

    public function index()
    {   
        $marks = $this->model::all();

        return view('admin.mark.index', compact('marks'));
    }

    public function show($id)
    {
        $mark = Mark::findOrFail($id);

        $products = Product::where('mark_id', $id)
                           ->select('id','name','sku','price','product_image')
                           ->paginate(12);

        return view('show', compact('mark','products'));
    }

    public function export()
    {
        $marks = $this->model::exportMarksData();

        return Excel::download(new MarksExport($marks), 'marcas.xlsx');
    }

    public function create()
    {
        return view('admin.mark.create');
    }

    public function store(StoreMarkRequest $request)
    {
        $params = $request->validated();

        if ($request->hasFile('logo_path')) {
            $path = $request->file('logo_path')->store('public/marks');
            $params['logo_path'] = str_replace('public/', '', $path);
        }

        $mark = $this->model->create([
            'name' => $params['name'],
            'description'   => $params['description'],
            'logo_path'     => $params['logo_path'] ?? null,
            'created_by_id' => Auth::user()->id,
        ]); 

        if($mark) {
            $mark->save();

            return redirect()->route('admin.mark.index')->with('success', 'Se guardo correctamente la marca.');
        } 
    }

    public function import(ImportExcelMarkRequest $request)
    {
        $params = $request->validated();

        $userId = Auth::user()->id;
        Excel::import(new MarksImport($userId), $request->file('excel_file'));

        return redirect()->route('admin.marks')->with('success', 'Se subió el archivo con éxito.');
    }

    public function edit($id)
    {
        $mark_edit = $this->model::find($id);

        return view('admin.mark.edit', compact('mark_edit'));
    }

    public function update(StoreMarkRequest $request)
    {
        $params = $request->validated();

        if ($request->hasFile('logo_path')) {
            $path = $request->file('logo_path')->store('public/marks');
            $logo_path = $data['logo_path'] = str_replace('public/', '', $path);
        }

        $mark_update = $this->model::where('id', $params['id'])->update([
            'name'          => $params['name'],
            'description'   => $params['description'],
            'logo_path'     => $logo_path,
            'updated_by_id' => Auth::user()->id,
        ]);

        if($mark_update) {
            return redirect()->route('admin.mark.index')->with('success', 'Se actualizo correctamente la marca.');
        }
    }

    public function delete(FindByIdMarkRequest $request)
    {
        $params = $request->validated();

        $delete_mark = $this->model::where('id', $params['id'])->delete();

        if($delete_mark) {
            return redirect()->route('admin.mark.index')->with('success', 'Se elimino correctamente la marca.');
        }
    }
}
