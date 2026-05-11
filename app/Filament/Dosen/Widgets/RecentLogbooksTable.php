<?php

namespace App\Filament\Dosen\Widgets;

use App\Models\Dosen;
use App\Models\Logbook;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class RecentLogbooksTable extends TableWidget
{
    protected static ?int $sort = 3;
    protected int|string|array $columnSpan = 'full';
    protected static ?string $heading = 'Logbook Terbaru';

    /**
     * Tabel 5 logbook terbaru dari mahasiswa bimbingan Dosen yang login.
     */
    public function table(Table $table): Table
    {
        $dosen = Dosen::where('user_id', Auth::id())->first();

        return $table
            ->query(
                Logbook::query()
                    ->when(
                        $dosen,
                        fn(Builder $q) => $q->whereHas(
                            'application',
                            fn(Builder $sq) => $sq->where('lecturer_id', $dosen->id)
                        ),
                        fn(Builder $q) => $q->whereRaw('1 = 0')
                    )
                    ->where('status', '!=', 'draft')
                    ->latest('student_submitted_at')
                    ->limit(5)
            )
            ->columns([
                TextColumn::make('application.student.studentProfile.full_name')
                    ->label('Mahasiswa')
                    ->weight('medium'),

                TextColumn::make('application.student.studentProfile.nim')
                    ->label('NIM'),

                TextColumn::make('start_date')
                    ->label('Periode')
                    ->date('d M Y')
                    ->description(fn($record) => 's/d ' . optional($record->end_date)->format('d M Y')),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state) => match ($state) {
                        'submitted', 'revised' => 'warning',
                        'approved_by_mentor'   => 'info',
                        'approved_by_dosen'    => 'success',
                        'rejected'             => 'danger',
                        default                => 'gray',
                    })
                    ->formatStateUsing(fn(string $state) => match ($state) {
                        'submitted'          => 'Dikirim',
                        'revised'            => 'Revisi',
                        'approved_by_mentor' => 'Disetujui Mentor',
                        'approved_by_dosen'  => 'Disetujui',
                        'rejected'           => 'Ditolak',
                        default              => ucfirst($state),
                    }),

                TextColumn::make('student_submitted_at')
                    ->label('Dikirim Pada')
                    ->dateTime('d M Y, H:i')
                    ->placeholder('-'),
            ])
            ->paginated(false);
    }
}
