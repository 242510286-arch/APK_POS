<?php

namespace App\Http\Controllers;

use App\Models\ItemPenjualan;
use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ItemPenjualanController extends Controller
{
<<<<<<< HEAD
=======
    /**
     * Display a listing of the resource.
     */
>>>>>>> 5416f579df75a9e2876c6b243c75f303f353fc36
    public function index()
    {
        //
    }

<<<<<<< HEAD
=======
    /**
     * Show the form for creating a new resource.
     */
>>>>>>> 5416f579df75a9e2876c6b243c75f303f353fc36
    public function create()
    {
        //
    }

<<<<<<< HEAD
=======
    /**
     * Store a newly created resource in storage.
     */
>>>>>>> 5416f579df75a9e2876c6b243c75f303f353fc36
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:produk,id',
<<<<<<< HEAD
            'quantity'   => 'required|integer|min:1',
        ]);

        $product = Produk::findOrFail($request->product_id);

        if ($product->stok < $request->quantity) {
            return redirect()
                ->route('admin.penjualan.create')
                ->with('errors', 'Produk stok tidak mencukupi');
        }

        DB::transaction(function () use ($request, $product) {
=======
            'quantity' => 'required|integer|min:1'
        ]);

        DB::transaction(function () use ($request) {
>>>>>>> 5416f579df75a9e2876c6b243c75f303f353fc36

            $sale = Penjualan::where('user_id', Auth::id())
                ->where('status', 'OPEN')
                ->firstOrFail();

<<<<<<< HEAD
            $product->lockForUpdate();

            $product->decrement('stok', $request->quantity);

=======
            $product = Produk::lockForUpdate()->findOrFail($request->product_id);

            // ❗ Cek stok
            if ($product->stok < $request->quantity) {
                return redirect()->route('penjualan.create')->with('errors', 'Produk stok tidak mencukupi');
            }

            // 🔽 Kurangi stok
            $product->decrement('stok', $request->quantity);

            // ➕ Update / insert item penjualan
>>>>>>> 5416f579df75a9e2876c6b243c75f303f353fc36
            $item = ItemPenjualan::where('penjualan_id', $sale->id)
                ->where('produk_id', $product->id)
                ->lockForUpdate()
                ->first();

            if ($item) {
<<<<<<< HEAD
                $item->kuantitas += $request->quantity;
            } else {
                $item = new ItemPenjualan([
                    'penjualan_id' => $sale->id,
                    'produk_id'    => $product->id,
                    'kuantitas'    => $request->quantity,
=======
                // UPDATE
                $item->kuantitas += $request->quantity;
            } else {
                // CREATE
                $item = new ItemPenjualan([
                    'penjualan_id' => $sale->id,
                    'produk_id' => $product->id,
                    'kuantitas' => $request->quantity,
>>>>>>> 5416f579df75a9e2876c6b243c75f303f353fc36
                    'harga_satuan' => $product->harga_jual,
                ]);
            }

<<<<<<< HEAD
            $item->subtotal = $item->kuantitas * $item->harga_satuan;
            $item->save();

            $sale->update([
                'total_pembayaran' => $sale->itemPenjualan()->sum('subtotal')
            ]);
        });

        return back()->with('success', 'Produk berhasil ditambahkan.');
    }

=======
            // hitung subtotal SETELAH kuantitas fix
            $item->subtotal = $item->kuantitas * $item->harga_satuan;
            $item->save();

            // TOTAL PEMBAYARAN
            $sale->total_pembayaran = $sale->itemPenjualan()->sum('subtotal');
            $sale->save();
        });

        return back();
    }

    /**
     * Display the specified resource.
     */
>>>>>>> 5416f579df75a9e2876c6b243c75f303f353fc36
    public function show(string $id)
    {
        //
    }

<<<<<<< HEAD
=======
    /**
     * Show the form for editing the specified resource.
     */
>>>>>>> 5416f579df75a9e2876c6b243c75f303f353fc36
    public function edit(string $id)
    {
        //
    }

<<<<<<< HEAD
    public function update(Request $request, ItemPenjualan $itempenjualan)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $produk = $itempenjualan->produk;

        $selisih = $request->quantity - $itempenjualan->kuantitas;

        if ($selisih > 0 && $produk->stok < $selisih) {
            return redirect()
                ->route('admin.penjualan.create')
                ->with('errors', 'Stok tidak mencukupi');
        }

        DB::transaction(function () use ($request, $itempenjualan, $produk, $selisih) {

            if ($selisih > 0) {
                $produk->decrement('stok', $selisih);
            }

            if ($selisih < 0) {
                $produk->increment('stok', abs($selisih));
            }

            $itempenjualan->update([
                'kuantitas' => $request->quantity,
                'subtotal'  => $request->quantity * $itempenjualan->harga_satuan,
            ]);

            $sale = $itempenjualan->penjualan;

            $sale->update([
                'total_pembayaran' => $sale->itemPenjualan()->sum('subtotal')
            ]);
        });

        return back()->with('success', 'Item berhasil diperbarui.');
    }

    public function destroy(ItemPenjualan $itempenjualan)
    {
        $this->authorize('delete', $itempenjualan);

        DB::transaction(function () use ($itempenjualan) {

            $produk = $itempenjualan->produk;
            $sale   = $itempenjualan->penjualan;

            $produk->increment('stok', $itempenjualan->kuantitas);

            $itempenjualan->delete();

            $sale->update([
                'total_pembayaran' => $sale->itemPenjualan()->sum('subtotal')
            ]);
        });

        return back()->with('success', 'Item berhasil dihapus.');
    }
}
=======
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ItemPenjualan $itempenjualan)
    {
        $request->validate([
    'quantity' => 'required|integer|min:1'
]);

DB::transaction(function () use ($request, $itempenjualan) {

    $produk = $itempenjualan->produk()->lockForUpdate()->first();

    $selisih = $request->quantity - $itempenjualan->kuantitas;

    // 🔍 Jika qty bertambah → kurangi stok
    if ($selisih > 0) {
        if ($produk->stock < $selisih) {
            return redirect()->route('penjualan.create')->with('errors', 'Stok tidak mencukupi');
        }
        $produk->decrement('stok', $selisih);
    }

    // 🔍 Jika qty berkurang → kembalikan stok
    if ($selisih < 0) {
        $produk->increment('stok', abs($selisih));
    }

    // 🔄 Update item
    $itempenjualan->update([
        'kuantitas' => $request->quantity,
        'subtotal' => $request->quantity * $itempenjualan->harga_satuan
    ]);

    // 🔄 Update total penjualan
    $itempenjualan->penjualan->update([
        'total_pembayaran' =>
            $itempenjualan->penjualan->itemPenjualan()->sum('subtotal')
    ]);
});

return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ItemPenjualan $itempenjualan)
    {
        $this->authorize('delete', $itempenjualan);
        
        DB::transaction(function () use ($itempenjualan) {

    $produk = $itempenjualan->produk;
    $sale = $itempenjualan->penjualan;

    // 🔼 Kembalikan stok
    $produk->increment('stok', $itempenjualan->kuantitas);

    // ❌ Hapus item
    $itempenjualan->delete();

    // 🔄 Update total penjualan
    $sale->update([
        'total_pembayaran' => $sale->itemPenjualan()->sum('subtotal')
    ]);
});

return back();
    }
}
>>>>>>> 5416f579df75a9e2876c6b243c75f303f353fc36
