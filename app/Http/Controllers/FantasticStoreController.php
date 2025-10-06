<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class FantasticStoreController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $produks = Produk::query()
            ->when($search, function ($query, $search) {
                $query->where('nama_produk', 'like', '%' . $search . '%')
                      ->orWhere('deskripsi', 'like', '%' . $search . '%');
            })
            ->orderBy('jumlah_yang_terjual', 'desc') // Order by jumlah_yang_terjual as requested
            ->paginate(12); // 12 items per page

        return view('fantasticstore', compact('produks'));
    }
}
