@extends('layouts.admin')

@php($isEdit = $facility->exists)

@section('title', $isEdit ? 'Ubah Fasilitas' : 'Tambah Fasilitas')
@section('subtitle', $isEdit ? 'Perbarui: '.$facility->name : 'Tambah fasilitas baru')

@section('header-actions')
    <a href="{{ route('admin.facilities.index') }}" class="btn-ghost">← Kembali</a>
@endsection

@section('content')
    <form method="POST"
          action="{{ $isEdit ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
          class="max-w-4xl">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="flex flex-col gap-5">
            <div class="card flex flex-col gap-5 p-6">
                <div class="grid grid-cols-1 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label for="name" class="field-label">Nama Fasilitas <span class="text-error">*</span></label>
                        <input id="name" name="name" type="text" required maxlength="150"
                               value="{{ old('name', $facility->name) }}" class="field-input" placeholder="Contoh: Lab Bahasa Multimedia">
                        @error('name')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="description" class="field-label">Keterangan</label>
                        <textarea id="description" name="description" rows="4" class="field-input"
                                  placeholder="Jelaskan fasilitas...">{{ old('description', $facility->description) }}</textarea>
                        @error('description')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="flex flex-col gap-1.5">
                            <label for="image" class="field-label">Path Gambar</label>
                            <input id="image" name="image" type="text" maxlength="255"
                                   value="{{ old('image', $facility->image) }}" class="field-input" placeholder="/images/fasilitas-1.svg">
                            @error('image')<p class="field-error">{{ $message }}</p>@enderror
                        </div>

                        <label class="flex min-h-11 items-center gap-2 rounded border border-outline-variant bg-surface px-4 font-body text-body-md text-on-surface">
                            <input type="checkbox" name="is_active" value="1" class="rounded border-outline-variant text-primary focus:ring-primary"
                                   @checked(old('is_active', $facility->is_active ?? true))>
                            Tampilkan fasilitas ke publik
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-3">
                <a href="{{ route('admin.facilities.index') }}" class="btn-ghost">Batal</a>
                <button type="submit" class="btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Fasilitas' }}</button>
            </div>
        </div>
    </form>
@endsection
