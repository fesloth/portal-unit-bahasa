@extends('layouts.admin')

@section('title', 'Kelola Sambutan Kepala Unit')
@section('subtitle', 'Sambutan yang tampil pada beranda dan halaman profil')

@section('content')
    <form method="POST" action="{{ route('admin.director-message.update') }}" class="max-w-4xl">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-5">
            <div class="card flex flex-col gap-5 p-6">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="flex flex-col gap-1.5">
                        <label for="name" class="field-label">Nama Kepala Unit <span class="text-error">*</span></label>
                        <input id="name" name="name" type="text" required maxlength="150"
                               value="{{ old('name', $director->name) }}" class="field-input" placeholder="Dr. Ratna Wijaya, M.Pd.">
                        @error('name')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="role" class="field-label">Jabatan</label>
                        <input id="role" name="role" type="text" maxlength="150"
                               value="{{ old('role', $director->role) }}" class="field-input" placeholder="Kepala Unit Bahasa">
                        @error('role')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="photo" class="field-label">Path Foto</label>
                        <input id="photo" name="photo" type="text" maxlength="255"
                               value="{{ old('photo', $director->photo) }}" class="field-input" placeholder="/images/sambutan.svg">
                        @error('photo')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="message" class="field-label">Isi Sambutan <span class="text-error">*</span></label>
                    <textarea id="message" name="message" rows="8" required class="field-input"
                              placeholder="Tuliskan sambutan kepala unit...">{{ old('message', $director->message) }}</textarea>
                    @error('message')<p class="field-error">{{ $message }}</p>@enderror
                    <p class="font-body text-body-sm text-on-surface-variant">Tampilan beranda memotong sambutan sekitar 320 karakter; versi lengkap tampil di halaman profil.</p>
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-3">
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
            </div>
        </div>
    </form>
@endsection
