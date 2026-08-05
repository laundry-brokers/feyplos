<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\ProductCategory;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Exports\ProductsCategoriesExport;
use App\Imports\ProductsCategoriesImport;
use App\Http\Requests\Admin\product_categories\UploadExcelRequest;
use App\Http\Requests\Admin\product_categories\StoreProductCategoryRequest;
use App\Http\Requests\Admin\product_categories\FindByIdProductCategoryRequest;

class ProductCategoryController extends Controller
{
    protected $model;

    public function __construct(ProductCategory $model)
    {
        $this->model = $model;
    }

    public function index()
    {
        $products_categories = $this->model::all();

        return view('admin.product_category.index', compact('products_categories'));
    }

    public function export()
    {
        $productsCategories = $this->model::exportProductsCategoriesData();

        return Excel::download(new ProductsCategoriesExport($productsCategories), 'categorias.xlsx');
    }

    public function create()
    {
        return view('admin.product_category.create');
    }

    public function store(StoreProductCategoryRequest $request)
    {
        $params = $request->validated();

        if ($request->hasFile('imagen_path')) {
            $path = $request->file('imagen_path')->store('public/products_categories');
            $params['imagen_path'] = str_replace('public/', '', $path);
        }

        $product_category = $this->model->create([
            'name'          => $params['name'],
            'description'   => $params['description'],
            'imagen_path'   => $params['imagen_path'] ?? null,
            'created_by_id' => Auth::user()->id,
        ]);

        if($product_category) {
            $product_category->save();

            return redirect()->route('admin.product_category.index')->with('success', 'Se guardo correctamente la categoria.');
        }
    }

    public function import(UploadExcelRequest $request)
    {
        $params = $request->validated();

        $userId = Auth::user()->id;
        Excel::import(new ProductsCategoriesimport($userId), $request->file('excel-file'));

        return redirect()->route('admin.product_category.products_categories')->with('success', 'Se subió el archivo con éxito.');
    }

    public function edit($id)
    {   
        $product_category = $this->model::find($id);

        return view('admin.product_category.edit', compact('product_category'));
    }

    public function update(StoreProductCategoryRequest $request)
    {
        $params = $request->validated();

        if ($request->hasFile('imagen_path')) {
            $path = $request->file('imagen_path')->store('public/products_categories');
            $imagen_path = $data['imagen_path'] = str_replace('public/', '', $path);
        }

        $product_category_update = $this->model::where('id', $params['id'])->update([
            'name'          => $params['name'],
            'description'   => $params['description'],
            'imagen_path'   => $imagen_path,
            'updated_by_id' => Auth::user()->id,
        ]);

        if($product_category_update) {
            return redirect()->route('admin.product_category.index')->with('success', 'Se actualizo correctamente la categoria.');
        }
    }

    public function delete(FindByIdProductCategoryRequest $request)
    {
        $params = $request->validated();

        $product_category_delete = $this->model::where('id', $params['id'])->delete();

        if($product_category_delete) {
            return redirect()->route('admin.product_category.index')->with('success', 'Se elimino correctamente la categoria.');
        }
    }
}
