<?php

namespace App\Http\Controllers;

use App\Models\Mitra;
use Illuminate\Http\Request;

class MitraController extends Controller
{
    /**
     * Menampilkan halaman daftar perusahaan mitra.
     */
    public function index(Request $request)
    {
        $query = Mitra::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('industry_type', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($industry = $request->input('industry')) {
            $query->where('industry_type', $industry);
        }

        $mitras     = $query->orderBy('name')->paginate(12)->withQueryString();
        $industries = Mitra::select('industry_type')
                        ->distinct()
                        ->orderBy('industry_type')
                        ->pluck('industry_type')
                        ->filter();

        return view('mitra.index', compact('mitras', 'industries'));
    }
}
