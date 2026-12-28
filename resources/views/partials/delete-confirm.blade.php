{{--
  Konfirmasi hapus dengan Alpine.js.
  Variabel: $action (url form), $itemLabel (nama data), $triggerLabel (label tombol opsional)
--}}
@php($triggerLabel = $triggerLabel ?? 'Hapus')

<div x-data="{ open: false }">
    <button type="button"
            @click="open = true"
            class="inline-flex items-center gap-1.5 rounded border border-error-container bg-error-container px-3 py-1.5 font-label text-label-md text-on-error-container transition-colors hover:bg-error hover:text-on-error">
        <x-icon name="trash" :size="16" />
        {{ $triggerLabel }}
    </button>

    <div x-show="open" x-cloak x-transition.opacity.duration.150ms
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
         role="dialog" aria-modal="true" aria-labelledby="confirm-title" @keydown.escape.window="open = false">
        <div class="w-full max-w-md rounded-md border border-outline-variant bg-surface p-6 shadow-xl" @click.outside="open = false">
            <h2 id="confirm-title" class="font-headline text-headline-sm text-on-surface">Konfirmasi Hapus</h2>
            <p class="mt-2 font-body text-body-md text-on-surface-variant">
                Anda akan menghapus <span class="font-semibold text-on-surface">“{{ $itemLabel }}”</span>.
                Data yang dihapus tidak dapat dikembalikan.
            </p>

            <form method="POST" action="{{ $action }}" x-ref="deleteForm" class="mt-5 flex justify-end gap-3">
                @csrf
                @method('DELETE')
                <button type="button" @click="open = false" class="btn-ghost">Batal</button>
                <button type="button" @click="$refs.deleteForm.submit()" class="btn-danger">Ya, Hapus</button>
            </form>
        </div>
    </div>
</div>
