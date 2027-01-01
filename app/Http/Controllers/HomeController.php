<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman katalog buku dengan fitur pencarian,
     * filter, sorting, dan paginasi.
     */
    public function index(Request $request)
    {
        // 1. Membuat query dasar buku
        $query = Buku::query();

        // 2. Pencarian berdasarkan judul, penulis, atau penerbit
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%")
                    ->orWhere('penerbit', 'like', "%{$search}%");
            });
        }

        // 3. Filter berdasarkan penerbit
        if ($request->filled('penerbit')) {
            $query->where('penerbit', $request->penerbit);
        }

        // 4. Filter berdasarkan ketersediaan stok
        if ($request->status === 'tersedia') {
            $query->where('stok', '>', 0);
        } elseif ($request->status === 'habis') {
            $query->where('stok', '<=', 0);
        }

        // 5. Pengurutan data buku
        switch ($request->sort) {
            case 'judul_asc':
                $query->orderBy('judul', 'asc');
                break;

            case 'judul_desc':
                $query->orderBy('judul', 'desc');
                break;

            case 'tahun_desc':
                $query->orderBy('tahun_terbit', 'desc');
                break;

            case 'tahun_asc':
                $query->orderBy('tahun_terbit', 'asc');
                break;

            case 'stok_desc':
                $query->orderBy('stok', 'desc');
                break;

            default:
                $query->latest();
                break;
        }

        // 6. Paginasi 8 buku dan mempertahankan parameter filter
        $buku = $query->paginate(8)->withQueryString();

        // 7. Mengambil daftar penerbit unik untuk dropdown filter
        $listPenerbit = Buku::select('penerbit')
            ->whereNotNull('penerbit')
            ->distinct()
            ->orderBy('penerbit')
            ->pluck('penerbit');

        // 8. Menampilkan halaman katalog
        return view('home', compact('buku', 'listPenerbit'));
    }

    /**
     * Menampilkan detail informasi sebuah buku untuk publik.
     */
    public function show(Buku $buku)
    {
        return view('home_show', compact('buku'));
    }
}
