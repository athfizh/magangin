<?php

namespace App\Http\Controllers;

use App\Models\Vacancy;
use App\Models\InternshipPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LowonganController extends Controller
{
    /**
     * Menampilkan halaman daftar lowongan magang dengan pencarian dan filter.
     * Filter: search (posisi JSON + nama mitra + deskripsi), address (mitra.address), status (buka/tutup).
     */
    public function index(Request $request)
    {
        $activePeriod = InternshipPeriod::where('is_active', true)->first();

        $query = Vacancy::query()
            ->when($activePeriod, function ($q) use ($activePeriod) {
                return $q->where('period_id', $activePeriod->id);
            }, function ($q) {
                return $q->whereNull('id');
            })
            ->with('mitra');

        // Filter: pencarian berdasarkan nama posisi (JSON), nama mitra, atau deskripsi
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhereRaw("LOWER(CAST(position AS CHAR)) LIKE ?", ['%' . strtolower($search) . '%'])
                  ->orWhereHas('mitra', fn($m) => $m->where('name', 'like', "%{$search}%"));
            });
        }

        // Filter: lokasi berdasarkan mitra.address (LIKE agar partial match provinsi)
        if ($address = $request->input('address')) {
            $query->whereHas('mitra', fn($m) => $m->where('address', 'like', "%{$address}%"));
        }

        // Filter: status buka/tutup
        if ($status = $request->input('status')) {
            if ($status === 'buka') {
                $query->where('is_active', true)->whereDate('end_date', '>=', now());
            } elseif ($status === 'tutup') {
                $query->where(function ($q) {
                    $q->where('is_active', false)->orWhereDate('end_date', '<', now());
                });
            }
        }

        $vacancies = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

        // Ambil daftar provinsi dari API untuk dropdown filter lokasi
        $provinces = [];
        $response  = Http::timeout(5)->get('https://wilayah.id/api/provinces.json');
        if ($response->successful()) {
            foreach ($response->json('data') ?? [] as $prov) {
                $provinces[] = $prov['name'];
            }
        }

        return view('lowongan.index', compact('vacancies', 'provinces'));
    }
}
