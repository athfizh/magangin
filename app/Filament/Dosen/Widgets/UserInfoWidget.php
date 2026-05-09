<?php

namespace App\Filament\Dosen\Widgets;

use App\Filament\Widgets\UserInfoWidget as BaseUserInfoWidget;

/**
 * Re-exports the shared UserInfoWidget for the Dosen panel context.
 * Disembunyikan dari dashboard — tidak digunakan lagi.
 */
class UserInfoWidget extends BaseUserInfoWidget
{
    protected static bool $isDiscovered = false;
}
