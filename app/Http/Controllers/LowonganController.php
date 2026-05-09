<?php

namespace App\Http\Controllers;

use App\Models\Vacancy;
use App\Models\InternshipPeriod;
use Illuminate\Http\Request;

class LowonganController extends Controller
{
    /**
     * Menampilkan halaman daftar lowongan magang dengan pencarian dan filter.
     */
    public function index(Request $request)
    {
        $activePeriod = InternshipPeriod::where('is_active', true)->first();

        $query = Vacancy::query()
            ->where('is_active', true)
            ->when($activePeriod, function ($q) use ($activePeriod) {
                return $q->where('period_id', $activePeriod->id);
            }, function ($q) {
                return $q->whereNull('id');
            })
            ->with('mitra');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('position', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('mitra', fn($m) => $m->where('name', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->input('status')) {
            if ($status === 'buka') {
                $query->whereDate('end_date', '>=', now());
            } elseif ($status === 'tutup') {
                $query->whereDate('end_date', '<', now());
            }
        }

        $vacancies = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

        return view('lowongan.index', compact('vacancies'));
    }
}
