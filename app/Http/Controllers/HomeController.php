<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\Mark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Js;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\NewSubscriber;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth')->only('index');
    }

    public function index()
    {
        return view('home');
    }

    public function welcome()
    {
        $user = auth()->user();
        $latestProducts = Product::latestWithMark();
        $marks = Mark::all();

        $logos = $marks->pluck('logo_path', 'id')->toArray();
        
        if($user && $user->hasRole('administrador')) {
            return redirect('/home');
        }

        return view('welcome', compact('latestProducts', 'marks', 'logos'));
    }

    public function servicios()
    {
        return view('servicios');
    }

    public function tienda()
    {
        $products       = Product::paginate(12);
        $latestProducts = Product::latestWithMark();

        return view('tienda', compact('products', 'latestProducts'));
    }

    public function product_detail($id)
    {
        $product = Product::find($id);
        $relatedProducts = $product->relatedProducts($id);

        return view('product_detail', compact('product', 'relatedProducts'));
    }

    public function partes()
    {
        $getByProductsForBrandDexter = Product::getByBrandDexter();
        $getByProductsForBrandLG = Product::getByBrandLG();
        $getByProductsForBrandFagor = Product::getByBrandFagor();
        $getByProductsForBrandMaytag = Product::getByBrandMaytag();

        return view('partes', compact('getByProductsForBrandDexter', 'getByProductsForBrandLG', 
                                      'getByProductsForBrandFagor', 'getByProductsForBrandMaytag'));
    }

    public function cart()
    {
        return view('cart');
    }

    public function showCategory($id)
    {
        $category = ProductCategory::findOrFail($id);

        $products = Product::where('category_id', $category->id)
            ->latest('id')
            ->paginate(12);

        return view('showCategory', compact('category', 'products'));
    }

   public function subscribe(Request $request)
    {
        $data = $request->validate([
            'email' => ['required','email:rfc','max:255'],
        ]);

        try {
            Mail::to('prueba@feyplos.com')->queue(new NewSubscriber($data['email']));
            return response()->json(['ok'=>true,'message'=>'¡Gracias por suscribirte!']);
        } catch (\Throwable $e) {
            Log::error('SMTP error', ['msg'=>$e->getMessage()]);
            return response()->json(['ok'=>false,'message'=>'No se pudo enviar por SMTP.'], 500);
        }
    }

    public function update(Request $request)
    {
        $cart = session('cart', []);
        $id = $request->input('id');
        $quantity = max(1, (int) $request->input('quantity'));

        if (isset($cart[$id])) {
            $cart[$id]['stock'] = $quantity;
            session(['cart' => $cart]);

            $subtotal = collect($cart)->reduce(fn($carry, $item) => $carry + ($item['price'] * $item['stock']), 0);
            return response()->json([
                'success' => true,
                'itemTotal' => number_format($cart[$id]['price'] * $cart[$id]['stock'], 2),
                'subtotal' => number_format($subtotal, 2),
            ]);
        }

        return response()->json(['success' => false], 404);
    }

    public function increase(Request $request)
    {
        $id = $request->input('id');
        $cart = session('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['stock']++;
            session(['cart' => $cart]);
        }

        return response()->json(['success' => true, 'newQty' => $cart[$id]['stock'], 'newTotal' => $cart[$id]['price'] * $cart[$id]['stock']]);
    }

    public function decrease(Request $request)
    {
        $id = $request->input('id');
        $cart = session('cart', []);
        if (isset($cart[$id]) && $cart[$id]['stock'] > 1) {
            $cart[$id]['stock']--;
            session(['cart' => $cart]);
        }
        return response()->json(['success' => true, 'newQty' => $cart[$id]['stock'], 'newTotal' => $cart[$id]['price'] * $cart[$id]['stock']]);
    }

    public function cartSumary()
    {
        $cart = session('cart', []);
        $total = collect($cart)->reduce(fn($carry, $item) => $carry + ($item['price'] * $item['stock']), 0);
        return response()->json([
            'total' => $total,
            'count' => count($cart),
        ]);
    }

    public function searchProducts()
    {
        $q = request('q');
        return Product::where('name', 'like', "%{$q}%")
            ->select('id', 'name', 'price', 'product_image')
            ->limit(5)
            ->get();
    }

    public function cartRemove($id)
    {
        $cart = session('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session(['cart' => $cart]);
        }

        $total = collect($cart)->reduce(fn($carry, $item) => $carry + $item['price'] * $item['stock'], 0);

        return response()->json([
            'cart'  => $cart,
            'total' => number_format($total, 2)
        ]);
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return response()->json(['success' => true]);
    }

    public function addCart(Request $request) 
    {
        $product = Product::findOrFail($request->id);
        $stock = $request->stock ?? 1;

        if ($product->stock < 1 || $product->price === null) {
            return response()->json([
                'error' => 'No hay disponibilidad'
            ], 400);
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['stock'] += $stock;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'product_image' => $product->image,
                'price' => $product->price,
                'stock' => $request->quantity,
                'category' => $product->category->name ?? 'N/A',
                'brand' => $product->mark->name ?? 'N/A',
            ];
        }

        session()->put('cart', $cart);

        return response()->json(['cart' => $cart, 'total' => $this->calculateTotal($cart)]);
    }

    public function addToCartDetail(Request $request)
    {
        $productId = $request->input('product_id');
        $stock = $request->input('stock', 1);

        $product = Product::findOrFail($productId);

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['stock'] += $stock;
        } else {
            $cart[$productId] = [
                'name' => $product->name,
                'price' => $product->price,
                'stock' => $stock,
                'product_image' => $product->product_image,
            ];
        }

        session(['cart' => $cart]);

        return redirect()->back()->with('success', 'Producto agregado al carrito.');
    }

    public function getCart()
    {
        $cart = session('cart', []);
        return response()->json([
            'cart' => $cart,
            'total' => $this->calculateTotal($cart)
        ]);
    }

    private function calculateTotal($cart)
    {
        return collect($cart)->sum(fn($item) => $item['price'] * $item['stock']);
    }

    public function addToCart(Request $request)
    {
        $product = Product::findOrFail($request->input('product_id'));
        $quantity = $request->input('stock', 1);

        $cart = session('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['stock'] += $quantity;
        } else {
            $cart[$product->id] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'stock' => $quantity,
                'product_image' => $product->product_image,
            ];
        }

        session(['cart' => $cart]);

        $cartView = view('partials.cart_sidebar_items', ['cart' => $cart])->render();
        $total = collect($cart)->reduce(fn($carry, $item) => $carry + ($item['price'] * $item['stock']), 0);

        return response()->json([
            'html' => $cartView,
            'total' => number_format($total, 2),
        ]);
    }
}
