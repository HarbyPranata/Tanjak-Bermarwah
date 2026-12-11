<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    // ========================================
    // 1. DAFTAR PESANAN
    // ========================================

    public function index(Request $request)
    {
        $orders = Order::withCount('items')
            ->when($request->filled('search'), function ($query) use ($request) {

                $search = $request->search;

                $query->where(function ($q) use ($search) {

                    $q->where('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_phone', 'like', "%{$search}%")
                        ->orWhere('id', $search);

                });

            })
            ->when($request->filled('status'), function ($query) use ($request) {

                $query->where('status', $request->status);

            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders', [
            'mode' => 'list',
            'orders' => $orders,
        ]);
    }


    // ========================================
    // 2. FORM TAMBAH PESANAN
    // ========================================

    public function create()
    {
        $products = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('admin.orders', [
            'mode' => 'create',
            'products' => $products,
        ]);
    }


    // ========================================
    // 3. SIMPAN PESANAN BARU
    // ========================================

    public function store(Request $request)
    {
        $validated = $request->validate([

            'customer_name' => [
                'required',
                'string',
                'max:255'
            ],

            'customer_phone' => [
                'required',
                'string',
                'max:30'
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000'
            ],

            'items' => [
                'required',
                'array',
                'min:1'
            ],

            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id'
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1'
            ],

        ]);

        $order = DB::transaction(function () use ($validated) {

            $orderItems = [];
            $total = 0;

            foreach ($validated['items'] as $item) {

                $product = Product::where('is_active', true)
                    ->lockForUpdate()
                    ->find($item['product_id']);

                if (!$product) {

                    throw ValidationException::withMessages([
                        'items' => 'Salah satu produk sudah tidak tersedia.',
                    ]);

                }

                $quantity = (int) $item['quantity'];

                if ($quantity > $product->stock) {

                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->name} tidak mencukupi. Stok tersedia: {$product->stock}.",
                    ]);

                }

                $price = (float) $product->price;
                $subtotal = $price * $quantity;

                $total += $subtotal;

                $orderItems[] = [

                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,

                ];

            }

            // SIMPAN DATA PESANAN
            $order = Order::create([

                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'notes' => $validated['notes'] ?? null,
                'total_price' => $total,
                'status' => 'pending',

            ]);

            // SIMPAN DETAIL PRODUK PESANAN
            $order->items()->createMany($orderItems);

            return $order;

        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Pesanan berhasil ditambahkan.');

    }


    // ========================================
    // 4. DETAIL PESANAN
    // ========================================

    public function show(Order $order)
    {
        $order->load('items.product');

        $orderCode = $this->makeOrderCode($order);

        return view('admin.orders', [

            'mode' => 'show',
            'order' => $order,
            'orderCode' => $orderCode,

        ]);
    }


    // ========================================
    // 5. FORM EDIT PESANAN
    // ========================================

    public function edit(Order $order)
    {
        $order->load('items');

        return view('admin.orders', [

            'mode' => 'edit',
            'order' => $order,

        ]);
    }


    // ========================================
    // 6. UPDATE DATA PESANAN
    // ========================================

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([

            'customer_name' => [
                'required',
                'string',
                'max:255'
            ],

            'customer_phone' => [
                'required',
                'string',
                'max:30'
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000'
            ],

            'status' => [
                'required',
                'in:pending,menunggu_konfirmasi,diproses,selesai,dibatalkan'
            ],

        ]);

        $order->update($validated);

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Data pesanan berhasil diperbarui.');

    }


    // ========================================
    // 7. HAPUS PESANAN
    // ========================================

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Pesanan berhasil dihapus.');

    }


    // ========================================
    // 8. MEMBUAT KODE PESANAN
    // ========================================

    private function makeOrderCode(Order $order): string
    {
        return 'TB-' .
            $order->created_at->format('Ymd') .
            '-' .
            str_pad($order->id, 6, '0', STR_PAD_LEFT);
    }

}