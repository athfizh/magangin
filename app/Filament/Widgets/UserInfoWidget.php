<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

/**
 * Dashboard header widget showing the currently logged-in user's role and display name.
 * Displayed at the top of the Admin dashboard.
 */
class UserInfoWidget extends Widget
{
    protected string $view = 'filament.widgets.user-info-widget';

    /** Render this widget at the very top of the dashboard */
    protected static ?int $sort = -2;

    protected int|string|array $columnSpan = 'full';

    /**
     * Pass user data to the Blade view.
     *
     * @return array<string, mixed>
     */
    public function getViewData(): array
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $roleConfig = [
            'admin' => [
                'label' => 'Administrator',
                'badge_color' => '#DC2626',    // red-600
                'bg_color'    => '#FEF2F2',    // red-50
                'border_color'=> '#FECACA',    // red-200
                'text_color'  => '#DC2626',
            ],
            'supervisor' => [
                'label' => 'Dosen Pembimbing',
                'badge_color' => '#16A34A',    // green-600
                'bg_color'    => '#F0FDF4',    // green-50
                'border_color'=> '#BBF7D0',    // green-200
                'text_color'  => '#16A34A',
            ],
            'intern_coordinator' => [
                'label' => 'Koordinator Magang',
                'badge_color' => '#D97706',    // amber-600
                'bg_color'    => '#FFFBEB',    // amber-50
                'border_color'=> '#FDE68A',    // amber-200
                'text_color'  => '#D97706',
            ],
            'student' => [
                'label' => 'Mahasiswa',
                'badge_color' => '#2563EB',    // blue-600
                'bg_color'    => '#EFF6FF',    // blue-50
                'border_color'=> '#BFDBFE',    // blue-200
                'text_color'  => '#2563EB',
            ],
            'mentor' => [
                'label' => 'Mentor Industri',
                'badge_color' => '#7C3AED',    // violet-600
                'bg_color'    => '#F5F3FF',    // violet-50
                'border_color'=> '#DDD6FE',    // violet-200
                'text_color'  => '#7C3AED',
            ],
        ];

        $role = $user->role ?? 'student';

        return [
            'display_name' => $user->getFilamentName(),
            'role_config'  => $roleConfig[$role] ?? $roleConfig['student'],
        ];
    }
}
