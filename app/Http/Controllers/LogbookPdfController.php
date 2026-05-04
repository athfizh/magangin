<?php

namespace App\Http\Controllers;

use App\Models\Logbook;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class LogbookPdfController extends Controller
{
    /**
     * Generate dan stream PDF logbook untuk logbook yang diberikan.
     *
     * @param  Logbook  $logbook
     * @return Response
     */
    public function download(Logbook $logbook): Response
    {
        // Eager-load relasi yang dibutuhkan oleh template
        $logbook->load([
            'activities',
            'application.student.studentProfile',
            'application.vacancy',
        ]);

        $profile    = $logbook->application?->student?->studentProfile;
        $activities = $logbook->activities;

        $pdf = Pdf::loadView('pdf.logbook-out', compact('logbook', 'profile', 'activities'))
            ->setPaper('a4', 'portrait');

        $filename = 'logbook-' . ($profile?->nim ?? $logbook->id) . '.pdf';

        return $pdf->stream($filename);
    }
}
