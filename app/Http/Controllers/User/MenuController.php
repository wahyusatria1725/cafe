<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu; 
use App\Models\Order; 
use App\Models\OrderItem; 
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\DB; 

class MenuController extends Controller
{
    /**
     * Menampilkan daftar menu untuk pengguna.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $menus = Menu::all(); 
        return view('user.menus.index', compact('menus')); 
    }

    /**
     * Memproses pesanan yang ditempatkan oleh pengguna.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function placeOrder(Request $request)
    {
        // Validasi ini menuntut adanya input 'items' dari form
        $request->validate([
            'table_number' => 'required|string|max:255',
            'items' => 'required|array', 
            'items.*.menu_id' => 'required|exists:menus,id', 
            'items.*.quantity' => 'required|integer|min:1', 
        ]);

        $user = Auth::user(); 

        try {
            DB::beginTransaction(); 

            // 1. Buat Order Utama
            $order = Order::create([
                'user_id' => $user->id,
                'table_number' => $request->table_number,
                'status' => 'pending', 
                'total_price' => 0, 
            ]);

            $totalPrice = 0;
            
            // 2. Loop melalui $request->items (yang dibuat oleh JS di index.blade.php)
            foreach ($request->items as $item) {
                $menu = Menu::find($item['menu_id']);

                if (!$menu) {
                    throw new \Exception("Menu dengan ID {$item['menu_id']} tidak ditemukan.");
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'quantity' => $item['quantity'],
                    'price' => $menu->price, 
                ]);

                $totalPrice += ($menu->price * $item['quantity']);
            }

            // 3. Update Total Harga
            $order->update(['total_price' => $totalPrice]);

            DB::commit(); 

            return redirect()->route('user.orders.history')->with('success', 'Pesanan Anda berhasil ditempatkan!');

        } catch (\Exception $e) {
            DB::rollBack(); 
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menempatkan pesanan: ' . $e->getMessage());
        }
    }
    
    /**
     * Menampilkan riwayat pesanan (order history) pengguna yang sedang login.
     *
     * @return \Illuminate\View\View
     */
    public function orderHistory()
    {
        $orders = Auth::user()->orders()
                            ->with(['orderItems', 'orderItems.menu']) 
                            ->latest()
                            ->get();

        return view('user.orders.history', compact('orders'));
    }
}