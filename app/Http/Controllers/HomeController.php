<?php

namespace App\Http\Controllers;

use App\Models\Vacancy;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman utama dengan data lowongan magang yang aktif.
     */
    public function index(Request $request)
    {
        $activePeriod = \App\Models\InternshipPeriod::where('is_active', true)->first();

        $query = Vacancy::query()
            ->where('is_active', true)
            ->when($activePeriod, function ($q) use ($activePeriod) {
                return $q->where('period_id', $activePeriod->id);
            }, function ($q) {
                return $q->whereNull('id'); // Jika tidak ada periode aktif, jangan tampilkan data
            })
            ->whereDate('end_date', '>=', now()) // Hanya lowongan yang belum ditutup
            ->with('coordinator');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                // Dalam Laravel JSON format disimpan dalam database, 'like' bisa mencocokkan string didalamnya
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Ambil masimal 6 card terbaru
        $vacancies = $query->orderBy('created_at', 'desc')->take(15)->get();

        return view('home', compact('vacancies'));
    }
}
