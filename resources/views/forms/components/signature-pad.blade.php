@php
    use Illuminate\Support\Facades\Storage;
    $state       = $getState();
    $statePath   = $getStatePath();
    $isFilePath  = $state && !str_starts_with($state, 'data:');
    $isBase64    = $state && str_starts_with($state, 'data:');
    $existingUrl = $isFilePath ? Storage::disk('public')->url($state) : null;
    $isDisabled  = $isDisabled();
@endphp

<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">

<style>[x-cloak]{display:none!important}</style>

{{-- Load SignaturePad.js library via CDN --}}
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

<div
    x-data="{
        pad: null,
        showExisting: {{ $isFilePath ? 'true' : 'false' }},
        existingUrl: @js($existingUrl),
        statePath: @js($statePath),
        localDataUrl: @js($isBase64 ? $state : null),
        isDisabled: @js($isDisabled),
        hasDrawn: {{ ($isBase64 || $isFilePath) ? 'true' : 'false' }},

        init() {
            this.$nextTick(() => {
                if (!this.showExisting && !this.isDisabled) {
                    this.initPad();
                }
            });
        },

        initPad() {
            const canvas = this.$refs.canvas;
            if (!canvas) return;
            
            // Resize canvas
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext('2d').scale(ratio, ratio);

            // Initialize SignaturePad
            this.pad = new SignaturePad(canvas, {
                penColor: '#111827',
                minWidth: 1.5,
                maxWidth: 3.5,
                velocityFilterWeight: 0.7,
                backgroundColor: 'rgba(255, 255, 255, 1)'
            });

            // Load existing base64 if any
            if (this.localDataUrl) {
                this.pad.fromDataURL(this.localDataUrl, { ratio: ratio });
                this.hasDrawn = true;
            }

            // Listen for drawing end to update Livewire state
            this.pad.addEventListener('endStroke', () => {
                if (this.pad.isEmpty()) return;
                this.hasDrawn = true;
                const dataUrl = this.pad.toDataURL('image/png');
                this.localDataUrl = dataUrl;
                $wire.set(this.statePath, dataUrl);
            });
        },

        undo() {
            if (!this.pad) return;
            const data = this.pad.toData();
            if (data.length > 0) {
                data.pop(); // remove the last dot or line
                this.pad.fromData(data);
                
                if (data.length === 0) {
                    this.doClear(true);
                } else {
                    const dataUrl = this.pad.toDataURL('image/png');
                    this.localDataUrl = dataUrl;
                    $wire.set(this.statePath, dataUrl);
                }
            }
        },

        doClear(resetWire) {
            if (this.pad) this.pad.clear();
            this.hasDrawn = false;
            this.localDataUrl = null;
            if (resetWire) $wire.set(this.statePath, null);
        },

        clearCanvas() { 
            this.doClear(true); 
        },

        switchToCanvas() {
            this.showExisting = false;
            this.$nextTick(() => { 
                this.initPad(); 
                this.doClear(true); 
            });
        }
    }"
    class="w-full"
>

    {{-- ─── Tanda tangan tersimpan (mode file) ─── --}}
    <div x-show="showExisting" x-cloak class="space-y-2 mb-1">
        <div class="border border-gray-200 rounded-xl p-3 bg-gray-50 inline-block">
            <img :src="existingUrl" alt="Tanda Tangan Tersimpan" class="h-28 object-contain">
        </div>
        <button type="button" @click="switchToCanvas()" x-show="!isDisabled"
            class="inline-flex items-center gap-1.5 text-xs font-medium text-amber-700 bg-amber-50 border border-amber-200 px-3 py-1.5 rounded-lg hover:bg-amber-100 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
            </svg>
            Ganti Tanda Tangan
        </button>
    </div>

    {{-- ─── Canvas mode ─── --}}
    <div x-show="!showExisting && !isDisabled" class="space-y-2">

        {{-- Area gambar --}}
        <div class="border-2 border-dashed border-gray-300 rounded-xl bg-white overflow-hidden cursor-crosshair relative select-none"
            style="touch-action:none; height: 180px;">
            <canvas x-ref="canvas" class="w-full h-full block"></canvas>
            
            <div x-show="!hasDrawn"
                class="absolute inset-0 flex items-center justify-center pointer-events-none">
                <p class="text-sm text-gray-300 select-none flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                    Tanda tangani di sini
                </p>
            </div>
        </div>

        {{-- Kontrol: Undo · Bersihkan + Status --}}
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-1.5">

                {{-- Undo --}}
                <button type="button" @click="undo()"
                    :disabled="!hasDrawn"
                    :class="!hasDrawn ? 'opacity-40 cursor-not-allowed' : 'hover:bg-gray-50 cursor-pointer'"
                    class="inline-flex items-center gap-1 text-xs font-medium text-gray-600 bg-white border border-gray-200 px-2.5 py-1.5 rounded-lg transition-colors"
                    title="Undo">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                    </svg>
                    Undo
                </button>

                {{-- Bersihkan --}}
                <button type="button" x-show="hasDrawn" x-cloak @click="clearCanvas()"
                    class="inline-flex items-center gap-1 text-xs font-medium text-red-600 bg-red-50 border border-red-200 px-2.5 py-1.5 rounded-lg hover:bg-red-100 transition-colors cursor-pointer"
                    title="Bersihkan semua">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Bersihkan
                </button>

            </div>

            {{-- Status --}}
            <div>
                <span x-show="hasDrawn" x-cloak class="inline-flex items-center gap-1 text-xs text-green-700 font-medium">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    Siap disimpan
                </span>
                <span x-show="!hasDrawn" class="text-xs text-gray-400">
                    Gunakan mouse atau sentuh layar untuk menggambar
                </span>
            </div>
        </div>

    </div>

</div>
</x-dynamic-component>
