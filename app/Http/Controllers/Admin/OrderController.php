<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    protected $model;

    public function __construct(Order $model)
    {
        $this->model = $model;
    }

    public function index()
    {
        $orders = $this->model::all();

        return view('admin.order.index', compact('orders'));
    }

    public function customerIndex(int $id = null)
    {
        $id = $id ?: auth()->id();
        $customerOrders = $this->model::customerOrdersWithUser($id);

        return view('admin.order.customerIndex', compact('customerOrders'));
    }

    public function customerShow(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }
        return view('admin.order.customerShow', compact('order'));
    }

    public function detailOrder($id)
    {
        $order = $this->model::findOrFail($id);

        return view('admin.order.detailOrder', compact('order'));
    }

    public function downloadTicket(Order $order)
    {
        $pdf = Pdf::loadView('pdf.order', compact('order'));
        return $pdf->download("ticket-{$order->id}.pdf");
    }
}
