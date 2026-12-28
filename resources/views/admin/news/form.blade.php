@extends('layouts.admin')

@php($isEdit = $news->exists)

@section('title', $isEdit ? 'Ubah Berita' : 'Tambah Berita')
@section('subtitle', $isEdit ? 'Perbarui: '.$news->title : 'Tulis berita baru untuk portal Unit Bahasa')

@section('header-actions')
    <a href="{{ route('admin.news.index') }}" class="btn-ghost">← Kembali</a>
@endsection

@section('content')
    <form method="POST"
          action="{{ $isEdit ? route('admin.news.update', $news) : route('admin.news.store') }}"
          class="max-w-4xl">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="flex flex-col gap-5">
            <div class="card flex flex-col gap-5 p-6">
                <div class="grid grid-cols-1 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label for="title" class="field-label">Judul <span class="text-error">*</span></label>
                        <input id="title" name="title" type="text" required maxlength="150"
                               value="{{ old('title', $news->title) }}" class="field-input" placeholder="Judul berita">
                        @error('title')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="excerpt" class="field-label">Ringkasan</label>
                        <input id="excerpt" name="excerpt" type="text" maxlength="255"
                               value="{{ old('excerpt', $news->excerpt) }}" class="field-input" placeholder="Ringkasan singkat (opsional)">
                        @error('excerpt')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="body" class="field-label">Isi Berita <span class="text-error">*</span></label>
                        <textarea id="body" name="body" rows="10" required
                                  class="field-input" placeholder="Tulis isi berita...">{{ old('body', $news->body) }}</textarea>
                        @error('body')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div class="flex flex-col gap-1.5">
                            <label for="image" class="field-label">Path Gambar</label>
                            <input id="image" name="image" type="text" maxlength="255"
                                   value="{{ old('image', $news->image) }}" class="field-input" placeholder="/images/berita-1.svg">
                            @error('image')<p class="field-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="published_at" class="field-label">Tanggal Terbit <span class="text-error">*</span></label>
                            <input id="published_at" name="published_at" type="date" required
                                   value="{{ old('published_at', $news->published_at?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="field-input">
                            @error('published_at')<p class="field-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <span class="field-label">Publikasi</span>
                            <label class="flex min-h-11 items-center gap-2 rounded border border-outline-variant bg-surface px-4 font-body text-body-md text-on-surface">
                                <input type="checkbox" name="is_published" value="1" class="rounded border-outline-variant text-primary focus:ring-primary"
                                       @checked(old('is_published', $news->is_published ?? true))>
                                Tampilkan ke publik
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-3">
                <a href="{{ route('admin.news.index') }}" class="btn-ghost">Batal</a>
                <button type="submit" class="btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Berita' }}</button>
            </div>
        </div>
    </form>
@endsection
