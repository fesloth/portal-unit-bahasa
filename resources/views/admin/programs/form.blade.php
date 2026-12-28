@extends('layouts.admin')

@php($isEdit = $program->exists)

@section('title', $isEdit ? 'Ubah Program' : 'Tambah Program')
@section('subtitle', $isEdit ? 'Perbarui: '.$program->name : 'Tambah program pembelajaran bahasa baru')

@section('header-actions')
    <a href="{{ route('admin.study-programs.index') }}" class="btn-ghost">← Kembali</a>
@endsection

@section('content')
    <form method="POST"
          action="{{ $isEdit ? route('admin.study-programs.update', $program) : route('admin.study-programs.store') }}"
          class="max-w-4xl">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="flex flex-col gap-5">
            <div class="card flex flex-col gap-5 p-6">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="flex flex-col gap-1.5">
                        <label for="name" class="field-label">Nama Program <span class="text-error">*</span></label>
                        <input id="name" name="name" type="text" required maxlength="150"
                               value="{{ old('name', $program->name) }}" class="field-input" placeholder="Contoh: TOEFL Preparation">
                        @error('name')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="level" class="field-label">Level</label>
                        <input id="level" name="level" type="text" maxlength="100"
                               value="{{ old('level', $program->level) }}" class="field-input" placeholder="Contoh: Menengah – Lanjut">
                        @error('level')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="duration" class="field-label">Durasi</label>
                        <input id="duration" name="duration" type="text" maxlength="100"
                               value="{{ old('duration', $program->duration) }}" class="field-input" placeholder="Contoh: 2 bulan (8 pekan)">
                        @error('duration')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="image" class="field-label">Path Gambar</label>
                        <input id="image" name="image" type="text" maxlength="255"
                               value="{{ old('image', $program->image) }}" class="field-input" placeholder="/images/program-1.svg">
                        @error('image')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5 md:col-span-2">
                        <label for="description" class="field-label">Deskripsi</label>
                        <textarea id="description" name="description" rows="5" class="field-input"
                                  placeholder="Jelaskan isi program...">{{ old('description', $program->description) }}</textarea>
                        @error('description')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <label class="flex min-h-11 items-center gap-2 rounded border border-outline-variant bg-surface px-4 font-body text-body-md text-on-surface md:col-span-2">
                        <input type="checkbox" name="is_active" value="1" class="rounded border-outline-variant text-primary focus:ring-primary"
                               @checked(old('is_active', $program->is_active ?? true))>
                        Tampilkan program ke publik
                    </label>
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-3">
                <a href="{{ route('admin.study-programs.index') }}" class="btn-ghost">Batal</a>
                <button type="submit" class="btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Program' }}</button>
            </div>
        </div>
    </form>
@endsection
