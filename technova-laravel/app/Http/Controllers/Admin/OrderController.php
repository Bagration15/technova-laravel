<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items']);
        
        // Filtro por estado
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        
        // Filtro por estado de pago
        if ($paymentStatus = $request->input('payment_status')) {
            $query->where('payment_status', $paymentStatus);
        }
        
        // Búsqueda
        if ($search = $request->input('search')) {
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'LIKE', "%{$search}%")
                  ->orWhere('customer_name', 'LIKE', "%{$search}%")
                  ->orWhere('customer_email', 'LIKE', "%{$search}%");
            });
        }
        
        // Filtro por fecha
        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        
        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }
        
        $orders = $query->latest()->paginate(20);
        
        return view('admin.orders.index', compact('orders'));
    }
    
    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);
        return view('admin.orders.show', compact('order'));
    }
    
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled'
        ]);
        
        $oldStatus = $order->status;
        $order->status = $request->status;
        
        // Actualizar fechas según el estado
        if ($request->status == 'shipped' && !$order->shipped_at) {
            $order->shipped_at = now();
        } elseif ($request->status == 'delivered' && !$order->delivered_at) {
            $order->delivered_at = now();
            if (!$order->shipped_at) {
                $order->shipped_at = now();
            }
        }
        
        // Si se cancela la orden, restaurar el stock
        if ($request->status == 'cancelled' && $oldStatus != 'cancelled') {
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increaseStock($item->quantity);
                }
            }
        }
        
        $order->save();
        
        // TODO: Enviar notificación al cliente sobre el cambio de estado
        
        return redirect()->back()
            ->with('success', 'Estado de la orden actualizado exitosamente.');
    }
    
    public function updatePaymentStatus(Request $request, Order $order)
    {
        $request->validate([
            'payment_status' => 'required|in:pending,paid,failed,refunded'
        ]);
        
        $order->payment_status = $request->payment_status;
        $order->save();
        
        return redirect()->back()
            ->with('success', 'Estado de pago actualizado exitosamente.');
    }
    
    public function destroy(Order $order)
    {
        // Solo permitir eliminar órdenes canceladas
        if ($order->status !== 'cancelled') {
            return redirect()->back()
                ->with('error', 'Solo se pueden eliminar órdenes canceladas.');
        }
        
        $order->delete();
        
        return redirect()->route('admin.orders.index')
            ->with('success', 'Orden eliminada exitosamente.');
    }
    
    public function export(Request $request)
    {
        $query = Order::with(['user', 'items']);
        
        // Aplicar los mismos filtros que en index
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        
        if ($paymentStatus = $request->input('payment_status')) {
            $query->where('payment_status', $paymentStatus);
        }
        
        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        
        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }
        
        $orders = $query->get();
        
        // Generar CSV
        $filename = 'orders_' . now()->format('Y-m-d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];
        
        $callback = function() use ($orders) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, [
                'Orden #', 'Fecha', 'Cliente', 'Email', 'Total', 
                'Estado', 'Estado Pago', 'Método Pago', 'Productos'
            ]);
            
            // Data
            foreach ($orders as $order) {
                $products = $order->items->map(function($item) {
                    return $item->product_name . ' x' . $item->quantity;
                })->implode(', ');
                
                fputcsv($file, [
                    $order->order_number,
                    $order->created_at->format('Y-m-d H:i'),
                    $order->customer_name,
                    $order->customer_email,
                    $order->total,
                    $order->status,
                    $order->payment_status,
                    $order->payment_method,
                    $products
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}
