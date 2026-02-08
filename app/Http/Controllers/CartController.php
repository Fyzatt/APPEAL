<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Alat;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $items = CartItem::with('alat')->where('id_user', $user->id_user)->get();
        return view('alat.cart', compact('items'));
    }

    public function add(Request $request, $id)
    {
        $user = Auth::user();
        $alat = Alat::find($id);

        // Validate alat exists and has stock
        if (!$alat || $alat->jumlah_stok < 1) {
            $message = !$alat ? 'Alat tidak ditemukan.' : 'Alat tidak tersedia.';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $message], 400);
            }
            return back()->with('error', $message);
        }

        // Check if item already in cart
        $cartItem = CartItem::where('id_user', $user->id_user)
                            ->where('id_alat', $id)
                            ->first();

        if ($cartItem) {
            // Item exists: try to increment quantity up to stok limit
            if ($cartItem->quantity < $alat->jumlah_stok) {
                $cartItem->quantity += 1;
                $cartItem->save();
                $message = 'Jumlah di keranjang ditingkatkan.';
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => $message,
                        'quantity' => $cartItem->quantity,
                        'totalQuantity' => $this->getTotalQuantity($user->id_user),
                    ]);
                }
                return back()->with('success', $message);
            }
            // Quantity already at max
            $message = 'Jumlah alat di keranjang sudah mencapai stok maksimum.';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $message], 400);
            }
            return back()->with('error', $message);
        }

        // Create new cart item
        CartItem::create([
            'id_user' => $user->id_user,
            'id_alat' => $id,
            'quantity' => 1,
        ]);

        $message = 'Alat ditambahkan ke keranjang.';
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'quantity' => 1,
                'totalQuantity' => $this->getTotalQuantity($user->id_user),
            ]);
        }
        return back()->with('success', $message);
    }

    private function getTotalQuantity($userId)
    {
        return CartItem::where('id_user', $userId)->sum('quantity');
    }

    public function remove(Request $request, $id)
    {
        $user = Auth::user();
        CartItem::where('id_user', $user->id_user)->where('id_alat', $id)->delete();
        return back()->with('success', 'Alat dihapus dari keranjang.');
    }

    public function count()
    {
        $user = Auth::user();
        $cartCount = CartItem::where('id_user', $user->id_user)->sum('quantity');
        $cartItems = CartItem::with('alat')->where('id_user', $user->id_user)->get()->map(function ($item) {
            return [
                'id_alat' => $item->id_alat,
                'nama_alat' => $item->alat->nama_alat,
                'quantity' => $item->quantity,
            ];
        });

        return response()->json([
            'count' => $cartCount,
            'items' => $cartItems
        ]);
    }
}
