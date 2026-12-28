@extends('layouts.admin')

@section('title', 'Kelola Profil Institusi')
@section('subtitle', 'Informasi umum Lingua Center – Unit Bahasa yang tampil di portal')

@section('content')
    <form method="POST" action="{{ route('admin.profile.update') }}" class="max-w-4xl">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-5">
            <div class="card flex flex-col gap-5 p-6">
                <h2 class="font-title text-title-lg text-on-surface">Identitas &amp; Kontak</h2>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="flex flex-col gap-1.5">
                        <label for="name" class="field-label">Nama Institusi <span class="text-error">*</span></label>
                        <input id="name" name="name" type="text" required maxlength="150"
                               value="{{ old('name', $profile->name) }}" class="field-input">
                        @error('name')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="tagline" class="field-label">Tagline</label>
                        <input id="tagline" name="tagline" type="text" maxlength="255"
                               value="{{ old('tagline', $profile->tagline) }}" class="field-input">
                        @error('tagline')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="phone" class="field-label">Telepon</label>
                        <input id="phone" name="phone" type="text" maxlength="50"
                               value="{{ old('phone', $profile->phone) }}" class="field-input" placeholder="(0274) 548-920">
                        @error('phone')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="email" class="field-label">Email</label>
                        <input id="email" name="email" type="email" maxlength="150"
                               value="{{ old('email', $profile->email) }}" class="field-input" placeholder="info@linguacenter.ac.id">
                        @error('email')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="address" class="field-label">Alamat</label>
                        <input id="address" name="address" type="text" maxlength="255"
                               value="{{ old('address', $profile->address) }}" class="field-input">
                        @error('address')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="operating_hours" class="field-label">Jam Operasional</label>
                        <input id="operating_hours" name="operating_hours" type="text" maxlength="150"
                               value="{{ old('operating_hours', $profile->operating_hours) }}" class="field-input" placeholder="Senin – Jumat, 08.00 – 16.00 WIB">
                        @error('operating_hours')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="website" class="field-label">Situs Web</label>
                        <input id="website" name="website" type="text" maxlength="150"
                               value="{{ old('website', $profile->website) }}" class="field-input" placeholder="linguacenter.ac.id">
                        @error('website')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="about" class="field-label">Tentang Unit Bahasa</label>
                    <textarea id="about" name="about" rows="8" class="field-input"
                              placeholder="Tuliskan profil singkat unit...">{{ old('about', $profile->about) }}</textarea>
                    @error('about')<p class="field-error">{{ $message }}</p>@enderror
                    <p class="font-body text-body-sm text-on-surface-variant">Pisahkan paragraf dengan satu baris kosong.</p>
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-3">
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
            </div>
        </div>
    </form>
@endsection
