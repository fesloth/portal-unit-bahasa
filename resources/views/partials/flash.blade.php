@if (session('success'))
    <div class="border-b border-success-container bg-success-container text-on-success-container" role="status">
        <div class="container-page flex items-start justify-between gap-4 py-3">
            <div class="flex items-start gap-2">
                <x-icon name="check" :size="18" class="mt-0.5" />
                <p class="font-body text-body-md">{{ session('success') }}</p>
            </div>
            <button type="button" class="text-on-success-container/70 hover:text-on-success-container" aria-label="Tutup pesan" onclick="this.parentElement.parentElement.remove()">
                <x-icon name="close" :size="16" />
            </button>
        </div>
    </div>
@endif

@if ($errors->any())
    <div class="border-b border-error-container bg-error-container text-on-error-container" role="alert">
        <div class="container-page py-3">
            <p class="font-label text-label-lg">Terdapat {{ $errors->count() }} kesalahan validasi:</p>
            <ul class="mt-1 list-inside list-disc font-body text-body-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
