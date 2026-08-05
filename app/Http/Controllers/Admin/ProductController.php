<?php

namespace App\Http\Controllers\Admin;

use App\Models\Mark;
use App\Models\Product;
use App\Models\PartNumber;
use Illuminate\Http\Request;
use App\Models\ProductCategory;
use App\Exports\ProductsExport;
use App\Imports\ProductsImport;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Admin\products\StoreProductRequest;
use App\Http\Requests\Admin\products\FindByIdProductRequest;
use App\Http\Requests\Admin\products\ImportExcelProductRequest;

class ProductController extends Controller
{
    protected $model;

    public function __construct(Product $model)
    {
        $this->model = $model;
    }

    public function index()
    {
        $products = $this->model::all();
        $marks = Mark::all();
        $categories = ProductCategory::all();

        return view('admin.product.index', compact('products', 'marks', 'categories'));
    }

    public function export()
    {
        $products = $this->model::exportProductData();

        return Excel::download(new ProductsExport($products), 'productos.xlsx');
    }

    public function create()
    {
        $marks = Mark::all();
        $categories = ProductCategory::all();

        return view('admin.product.create', compact('marks', 'categories'));
    }

    public function details($id)
    {
        $product = $this->model::find($id);
        $categories = ProductCategory::all();
        $marks = Mark::all();

        return view('admin.product.details', compact('product', 'categories', 'marks'));
    }

    public function store(StoreProductRequest $request)
    {
        $params = $request->validated();

        $productImagePath = null;
        if ($request->hasFile('product_image') && $request->file('product_image')->isValid()) {
            $productImage = $request->file('product_image');
            $productImagePath = $productImage->store('public/img/product_image');
            $productImagePath = str_replace('public/', '', $productImagePath);
        }

        $product = $this->model->create([
            'sku'                    => $params['sku'] ?? null,
            'name'                   => $params['name'],
            'wholesale_price'        => $params['wholesale_price'] ?? null,
            'available_for_delivery' => $request->boolean('available_for_delivery'),
            'currency'               => $params['currency'] ?? 'MXN',
            'price'                  => $params['price'],
            'mark_id'                => $params['mark_id'],
            'description'            => $params['description'] ?? null,
            'category_id'            => $params['category_id'],
            'stock'                  => $params['stock'],
            'product_image'          => $productImagePath,
            'created_by_id'          => auth()->user()->id,
        ]);

        if ($product) {
            $product->save();
            return redirect()->route('admin.product.index')->with('success', 'Se guardó correctamente el producto.');
        }

        return back()->withErrors(['msg' => 'Error al guardar el producto'])->withInput();
    }

    public function import(ImportExcelProductRequest $request)
    {
        $params = $request->validated();

        $userId = Auth::user()->id;
        $import = new ProductsImport($userId);
        Excel::import($import, $request->file('excel_file'));

        $duplicated = $import->skipped;

        if(count($duplicated)) {
            return redirect()->route('admin.product.index')->with('error', 'Algunos productos ya existían y no se importaron: ' . implode(', ', $duplicated));
        }

        return redirect()->route('admin.product.index')->with('success', 'Se importaron todos los productos correctamente.');
    }

    public function edit($id) 
    {
        $marks = Mark::all();
        $categories = ProductCategory::all();
        $product = $this->model::find($id);

        return view('admin.product.edit', compact('product', 'marks', 'categories'));
    }

    public function update(StoreProductRequest $request)
    {
        $params = $request->validated();
        $product = $this->model::findOrFail($params['id']);

        $productImagePath = $product->product_image;
        if ($request->hasFile('product_image') && $request->file('product_image')->isValid()) {
            $productImagePath = $request->file('product_image')->store('public/img/product_image');
            $productImagePath = str_replace('public/', '', $productImagePath);
        }

        $product->update([
            'sku'                    => $params['sku'] ?? $product->sku,
            'name'                   => $params['name'] ?? $product->name,
            'wholesale_price'        => $params['wholesale_price'] ?? $product->wholesale_price,
            'available_for_delivery' => $params['available_for_delivery'] ?? $product->available_for_delivery,
            'currency'               => $params['currency'] ?? $product->currency,
            'price'                  => $params['price'],
            'mark_id'                => $params['mark_id'],
            'description'            => $params['description'] ?? null,
            'category_id'            => $params['category_id'],
            'stock'                  => $params['stock'],
            'product_image'          => $productImagePath,
            'updated_by_id'          => auth()->user()->id,
        ]);

        return redirect()->route('admin.product.index')->with('success', 'Se actualizó correctamente el producto.');
    }

    public function delete(FindByIdProductRequest $request)
    {
        $params = $request->validated();

        $product_delete = $this->model::where('id', $params['id'])->delete();

        if($product_delete) {
            return redirect()->route('admin.product.index')->with('success', 'Se elimino correctamente el producto.');
        }
    }
}
