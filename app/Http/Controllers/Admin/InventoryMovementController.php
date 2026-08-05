<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\InventoryMovement;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Admin\inventory\StoreInventoryMovementRequest;
use App\Http\Requests\Admin\inventory\FindByInventoryMovementRequest;

class InventoryMovementController extends Controller
{
    protected $model;

    public function __construct(InventoryMovement $model) 
    {
        $this->model = $model;
    }

    public function index()
    {
        $inventories = $this->model::all();

        return view('admin.inventory.index', compact('inventories'));
    }

    public function create()
    {
        $products = Product::all();

        return view('admin.inventory.create', compact('products'));
    }

    public function store(StoreInventoryMovementRequest $request)
    {
        $params = $request->validated();

        $inventory = $this->model->create([
            'product_id' => $params['product_id'],
            'type'       => $params['type'],
            'quantity'   => $params['quantity'],
            'reference'  => $params['reference'] ?? NULL,
            'user_id'    => Auth::user()->id,
        ]); 

        if ($inventory) {
            $product = Product::findOrFail($params['product_id']);

            if ($params['type'] === 'in') {
                $product->increment('stock', $params['quantity']);
            } elseif ($params['type'] === 'out') {
                $product->decrement('stock', $params['quantity']);
            }

            return redirect()->route('admin.inventory.index')->with('success', 'Movimiento registrado y stock actualizado.');
        }

        return back()->withInput()->withErrors(['general' => 'No se pudo guardar el movimiento.']);
    }

    public function delete(FindByInventoryMovementRequest $request) 
    {
        $params = $request->validated();
        $id     = $params['id'];

        $movement = $this->model::findOrFail($id);
        $product  = $movement->product;

        switch ($movement->type) {
            case 'in':
                $product->decrement('stock', $movement->quantity);
                break;
            case 'out':
                $product->increment('stock', $movement->quantity);
                break;
            case 'adjustment':
                $product->decrement('stock', $movement->quantity);
                break;
        }

        $deleted = $this->model::where('id', $id)->delete();

        if ($deleted) {
            return redirect()
                ->route('admin.inventory.index')
                ->with('success', 'Movimiento eliminado y stock revertido.');
        }

        return back()->withErrors(['general' => 'No se pudo eliminar el movimiento.']);
    }
    }
