<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Peminjaman;
use App\Models\Alat;
use App\Models\DetailPeminjaman;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class CheckoutController extends Controller
{
    public function show(Request $request)
    {
        $user = Auth::user();
        
        // Check if there's a direct checkout item from "pinjam langsung"
        $directCheckoutAlat = session()->get('direct_checkout_alat');
        
        if ($directCheckoutAlat) {
            // Direct checkout from "Pinjam Langsung" button
            // Format item dengan struktur yang sama seperti CartItem (punya alat)
            $items = collect([$directCheckoutAlat]);
        } else {
            // Checkout from cart
            $items = CartItem::with('alat')->where('id_user', $user->id_user)->get();
            if ($items->isEmpty()) {
                return redirect()->route('alat.kategori')->with('error', 'Keranjang kosong.');
            }
        }
        
        return view('alat.checkout', ['items' => $items]);
    }

    // Single-item immediate checkout
    public function now(Request $request, $id)
    {
        $alat = Alat::with('kategori')->find($id);
        if (!$alat || $alat->jumlah_stok < 1) {
            return back()->with('error', 'Alat tidak tersedia.');
        }
        
        // Store alat in session with structure: { alat: $alat }
        session()->put('direct_checkout_alat', (object)[
            'alat' => $alat,  // Make it compatible with form that expects $it->alat->id_alat
        ]);
        
        return redirect()->route('checkout.show');
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        \Log::info('=== CHECKOUT STARTED ===');
        \Log::info('User ID: ' . $user->id_user . ', User Name: ' . $user->name);
        \Log::info('Request Data: ' . json_encode($request->all()));

        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'phone' => ['required','regex:/^[0-9+\-\s]{6,20}$/'],
        ]);

        if ($validator->fails()) {
            \Log::warning('Validation failed: ' . json_encode($validator->errors()->toArray()));
            return back()->withErrors($validator)->withInput();
        }

        // get items either from cart or passed ids
        $itemIds = $request->input('item_ids', []);
        $quantities = $request->input('quantities', []);
        \Log::info('Item IDs from form: ' . json_encode($itemIds));
        \Log::info('Quantities from form: ' . json_encode($quantities));
        
        // Store untuk menyimpan item dengan quantity
        $items = [];
        
        if (empty($itemIds)) {
            // use user's cart
            \Log::info('No item_ids in form, fetching from cart...');
            $cart = CartItem::with('alat')->where('id_user', $user->id_user)->get();
            foreach ($cart as $cartItem) {
                $items[] = [
                    'id_alat' => $cartItem->id_alat,
                    'qty' => $cartItem->quantity ?? 1,
                ];
            }
            \Log::info('Items from cart: ' . json_encode($items));
        } else {
            // From form - use quantities if provided
            foreach ($itemIds as $index => $id_alat) {
                $qty = isset($quantities[$index]) ? (int)$quantities[$index] : 1;
                $items[] = [
                    'id_alat' => $id_alat,
                    'qty' => $qty,
                ];
            }
            \Log::info('Items from form: ' . json_encode($items));
        }

        \Log::info('Final Items for checkout: ' . json_encode($items));

        if (empty($items)) {
            \Log::warning('No items found for checkout');
            return back()->with('error', 'Tidak ada alat untuk dipinjam.');
        }

        // Create one peminjaman record and related detail_peminjaman rows
        DB::beginTransaction();
        try {
            // Create peminjaman with status pending untuk disetujui petugas
            $peminjaman = Peminjaman::create([
                'id_user' => $user->id_user,
                'id_petugas' => null,
                'tgl_disetujui' => null,  // akan diisi petugas saat menyetujui
                'tgl_pengembalian' => null,  // akan diisi petugas saat menyetujui
                'status' => 'pending',  // status pending menunggu persetujuan petugas
                'email' => $request->input('email'),  // Simpan email dari form
                'phone' => $request->input('phone'),  // Simpan phone dari form
            ]);
            
            \Log::info('✅ Peminjaman created with ID: ' . $peminjaman->id_peminjaman);

            // For each item, create detail record and decrement stock
            foreach ($items as $item) {
                $id_alat = $item['id_alat'];
                $qty = $item['qty'];
                
                $alat = Alat::find($id_alat);
                if (!$alat) {
                    \Log::warning('Alat not found: ' . $id_alat);
                    continue;
                }

                DetailPeminjaman::create([
                    'id_peminjaman' => $peminjaman->id_peminjaman,
                    'id_alat' => $id_alat,
                    'qty' => $qty,
                ]);
                
                \Log::info('✅ Detail peminjaman created for alat: ' . $id_alat . ' (' . $alat->nama_alat . ') with qty: ' . $qty);

                    // decrement stock safely
                    if ($alat->jumlah_stok >= $qty) {
                        // Use model helper to adjust stock and status safely
                        $newStock = $alat->adjustStock(-$qty);
                        \Log::info('✅ Stock decremented for alat: ' . $id_alat . ', Sisa: ' . $newStock);
                    } else {
                    // If insufficient stock, rollback and return error
                    DB::rollBack();
                    \Log::error('❌ Insufficient stock for alat: ' . $id_alat . ', available: ' . $alat->jumlah_stok);
                    return back()->with('error', "Stok tidak cukup untuk: {$alat->nama_alat}");
                }
            }

            // clear user's cart
            CartItem::where('id_user', $user->id_user)->delete();
            \Log::info('✅ Cart cleared for user: ' . $user->id_user);

            DB::commit();
            \Log::info('=== ✅ CHECKOUT COMPLETED SUCCESSFULLY ===');
            return redirect()->route('dashboard')->with('success', 'Permintaan peminjaman dikirim. Status akan diperbarui oleh petugas.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('=== ❌ CHECKOUT ERROR ===');
            \Log::error('Error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return back()->with('error', 'Gagal memproses peminjaman: ' . $e->getMessage());
        }
    }
}
