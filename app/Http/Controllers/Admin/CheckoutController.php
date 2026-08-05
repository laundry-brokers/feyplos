<?php

namespace App\Http\Controllers\Admin;


use Mail;
use Stripe\Charge;
use Stripe\Stripe;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Support\Arr;
use App\Mail\OrderConfirmation;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Services\PayPalClient;
use PayPalCheckoutSdk\Orders\OrdersCreateRequest;
use App\Http\Requests\Admin\checkout\StoreCheckoutRequest;
use PayPalCheckoutSdk\Orders\OrdersCaptureRequest;

class CheckoutController extends Controller
{
    public function checkout()
    {
        return view('checkout');
    }

    public function submit(StoreCheckoutRequest $request)
    {
        $params = $request->validated();
        $cart   = session('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Tu carrito está vacío.');
        }
        $total = collect($cart)->sum(fn($item)=> $item['price']*$item['stock']);

        try {
            DB::beginTransaction();
            Stripe::setApiKey(config('services.stripe.secret'));
            $charge = Charge::create([
                'amount'        => intval($total*100),
                'currency'      => 'mxn',
                'source'        => $params['stripeToken'],
                'description'   => 'Compra ecommerce',
                'receipt_email' => $params['email'],
            ]);

            $order = Order::create([
                'user_id'           => Auth::id(),
                'first_name'        => Auth::check() ? Auth::user()->first_name : $params['first_name'],
                'last_name'         => Auth::check() ? Auth::user()->last_name  : $params['last_name'],
                'email'             => $params['email'],
                'phone'             => $params['phone'],
                'street_address'    => $params['street_address'],
                'postal_code'       => $params['postal_code'],
                'city'              => $params['city'],
                'state'             => $params['state'],
                'country'           => $params['country'],
                'total'             => $total,
                'stripe_payment_id' => $charge->id,
            ]);

            foreach ($cart as $productId => $item) {
                $product = Product::findOrFail($productId);
                if ($product->stock < $item['stock']) {
                    throw new \Exception("No hay stock de {$product->name}.");
                }
                OrderItem::create([
                    'order_id'      => $order->id,
                    'product_id'    => $product->id,
                    'product_name'  => $item['name'],
                    'category_name' => $item['category'] ?? 'N/A',
                    'brand_name'    => $item['brand'] ?? 'N/A',
                    'quantity'      => $item['stock'],
                    'price'         => $item['price'],
                ]);
                $product->decrement('stock', $item['stock']);
            }

            DB::commit();

            Mail::to($order->email)->send(new OrderConfirmation($order));

            session()->forget('cart');
            return redirect()->route('checkout.success', ['order' => $order]);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Hubo un problema: '.$e->getMessage());
        }
    }

    public function storeDraft(Request $request)
    {
        session(['checkout' => $request->all()]);

        return response()->json(['ok' => true]);
    }

    public function createPaypalOrder(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return response()->json(['error'=>'Carrito vacío'], 400);
        }

        $total = collect($cart)->sum(fn($i)=> $i['price']*$i['stock']);
        $client = PayPalClient::client();

        $req = new OrdersCreateRequest();
        $req->prefer('return=representation');
        $req->body = [
        'intent' => 'CAPTURE',
        'purchase_units' => [[
            'amount'=>[
            'currency_code'=>'MXN',
            'value'=>number_format($total,2,'.','')
            ]
        ]],
        'application_context'=>[
            'cancel_url'=>route('checkout.cancel'),
            'return_url'=>route('checkout.capture'),
        ],
        ];

        $res     = $client->execute($req);
        $orderID = $res->result->id;
        return response()->json(['orderID'=>$orderID]);
    }


   public function submitPaypal(StoreCheckoutRequest $request)
    {
        $params = $request->validated();
        $cart   = session('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Tu carrito está vacío.');
        }

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['stock']);
        $client = PayPalClient::client();

        $orderRequest = new OrdersCreateRequest();
        $orderRequest->prefer('return=representation');

        $orderRequest->body = [
            'intent' => 'CAPTURE',
            'purchase_units' => [[
                'amount' => [
                    'currency_code' => 'MXN',
                    'value' => number_format($total, 2, '.', '')
                ]
            ]],

            'application_context' => [
                'cancel_url' => route('checkout.cancel'),
                'return_url' => route('checkout.capture')
            ]
        ];

        try {
            $response = $client->execute($orderRequest);

            foreach ($response->result->links as $link) {
                if ($link->rel === 'approve') {
                    $orderID = $response->result->id;
                    return response()->json(['orderID' => $orderID]);
                }
            }

            return response()->json(['error' => 'No se encontró orden'], 500);
        } catch (\Exception $e) {
            return back()->with('error', 'Error al inicializar PayPal: '.$e->getMessage());
        }
    }

    public function capture(Request $request)
    {
        $token = $request->query('token');
        $client = PayPalClient::client();

        $captureRequest = new OrdersCaptureRequest($token);
        $captureRequest->prefer('return=representation');
        $capture = $client->execute($captureRequest);

        if ($capture->result->status !== 'COMPLETED') {
            return redirect()->route('checkout.cancel')
                            ->with('error',"Pago no completado: {$capture->result->status}");
        }

        DB::beginTransaction();
        try {
            $data = session('checkout');
            $cart  = session('cart', []);
            $total = collect($cart)->sum(fn($i)=> $i['price'] * $i['stock']);

            $order = Order::create([
                'user_id'            => Auth::id(),
                'first_name'         => $data['first_name'],
                'last_name'          => $data['last_name'],
                'email'              => $data['email'],
                'phone'              => $data['phone'] ?? null,
                'street_address'     => $data['street_address'],
                'postal_code'        => $data['postal_code'],
                'city'               => $data['city'],
                'state'              => $data['state'],
                'country'            => $data['country'],
                'total'              => $total,
                'paypal_order_id'    => $token,
            ]);

           foreach ($cart as $pid => $item) {
                OrderItem::create([
                    'order_id'       => $order->id,
                    'product_id'     => $pid,
                    'product_name'   => $item['name'],
                    'category_name'  => $item['category'] ?? 'N/D',
                    'brand_name'     => $item['brand']    ?? 'N/D',
                    'quantity'       => $item['stock'],
                    'price'          => $item['price'],
                ]);

                Product::find($pid)->decrement('stock', $item['stock']);
            }

            DB::commit();
            Mail::to($order->email)->send(new OrderConfirmation($order));

            session()->forget(['cart','checkout']);
            return redirect()->route('checkout.success', ['order' => $order]);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('cart')
                 ->with('error', $e->getMessage());
        }
    }

    public function success(Request $request)
    {
        $order = Order::findOrFail($request->order);
        return view('checkout.success', compact('order'));
    }
}
