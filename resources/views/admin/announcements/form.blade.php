@extends('layouts.admin')

@php($isEdit = $announcement->exists)

@section('title', $isEdit ? 'Ubah Pengumuman' : 'Tambah Pengumuman')
@section('subtitle', $isEdit ? 'Perbarui: '.$announcement->title : 'Buat pengumuman resmi baru')

@section('header-actions')
    <a href="{{ route('admin.announcements.index') }}" class="btn-ghost">← Kembali</a>
@endsection

@section('content')
    <form method="POST"
          action="{{ $isEdit ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}"
          class="max-w-4xl">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="flex flex-col gap-5">
            <div class="card flex flex-col gap-5 p-6">
                <div class="flex flex-col gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label for="title" class="field-label">Judul <span class="text-error">*</span></label>
                        <input id="title" name="title" type="text" required maxlength="150"
                               value="{{ old('title', $announcement->title) }}" class="field-input" placeholder="Judul pengumuman">
                        @error('title')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="body" class="field-label">Isi Pengumuman <span class="text-error">*</span></label>
                        <textarea id="body" name="body" rows="8" required class="field-input"
                                  placeholder="Tulis isi pengumuman...">{{ old('body', $announcement->body) }}</textarea>
                        @error('body')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div class="flex flex-col gap-1.5">
                            <label for="published_at" class="field-label">Tanggal Terbit <span class="text-error">*</span></label>
                            <input id="published_at" name="published_at" type="date" required
                                   value="{{ old('published_at', $announcement->published_at?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="field-input">
                            @error('published_at')<p class="field-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="expires_at" class="field-label">Berlaku S/D</label>
                            <input id="expires_at" name="expires_at" type="date"
                                   value="{{ old('expires_at', $announcement->expires_at?->format('Y-m-d')) }}" class="field-input">
                            @error('expires_at')<p class="field-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <span class="field-label">Publikasi</span>
                            <label class="flex min-h-11 items-center gap-2 rounded border border-outline-variant bg-surface px-4 font-body text-body-md text-on-surface">
                                <input type="checkbox" name="is_published" value="1" class="rounded border-outline-variant text-primary focus:ring-primary"
                                       @checked(old('is_published', $announcement->is_published ?? true))>
                                Tampilkan ke publik
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-3">
                <a href="{{ route('admin.announcements.index') }}" class="btn-ghost">Batal</a>
                <button type="submit" class="btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Pengumuman' }}</button>
            </div>
        </div>
    </form>
@endsection
