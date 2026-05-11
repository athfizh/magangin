<?php

namespace App\Forms\Components;

use Filament\Forms\Components\Field;

/**
 * SignaturePad — Custom Filament field yang merender canvas HTML5
 * untuk mengambil tanda tangan langsung di web.
 *
 * State disimpan sebagai base64 data URL (data:image/png;base64,...).
 * Konversi ke file dilakukan di halaman Create/Edit masing-masing resource.
 *
 * Penggunaan:
 *   SignaturePad::make('signature_path')
 *       ->label('Tanda Tangan')
 *       ->required()      // opsional: jadikan wajib
 *       ->columnSpanFull()
 */
class SignaturePad extends Field
{
    protected string $view = 'forms.components.signature-pad';
}
