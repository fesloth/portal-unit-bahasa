@extends('layouts.admin')

@php($isEdit = $test->exists)

@section('title', $isEdit ? 'Ubah Jadwal Tes' : 'Tambah Jadwal Tes')
@section('subtitle', $isEdit ? 'Perbarui data: '.$test->name : 'Isi formulir berikut untuk menambah jadwal tes baru')

@section('header-actions')
    <a href="{{ route('admin.language-tests.index') }}" class="btn-ghost">← Kembali</a>
@endsection

@section('content')
    <form method="POST"
          action="{{ $isEdit ? route('admin.language-tests.update', $test) : route('admin.language-tests.store') }}"
          class="max-w-4xl">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="flex flex-col gap-5">
            <div class="card flex flex-col gap-5 p-6">
                <h2 class="font-title text-title-lg text-on-surface">Data Utama Tes</h2>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="flex flex-col gap-1.5">
                        <label for="name" class="field-label">Nama Tes <span class="text-error">*</span></label>
                        <input id="name" name="name" type="text" required maxlength="150"
                               value="{{ old('name', $test->name) }}" placeholder="Contoh: TOEFL Prediction – Gelombang I" class="field-input">
                        @error('name')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="language" class="field-label">Bahasa <span class="text-error">*</span></label>
                        <input id="language" name="language" type="text" required maxlength="50"
                               value="{{ old('language', $test->language ?? 'Inggris') }}" class="field-input">
                        @error('language')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="test_type" class="field-label">Jenis Tes <span class="text-error">*</span></label>
                        <select id="test_type" name="test_type" required class="field-input">
                            <option value="">Pilih jenis tes</option>
                            @foreach (\App\Models\LanguageTest::TYPES as $type)
                                <option value="{{ $type }}" @selected(old('test_type', $test->test_type) === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                        @error('test_type')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="status" class="field-label">Status <span class="text-error">*</span></label>
                        <select id="status" name="status" required class="field-input">
                            <option value="">Pilih status</option>
                            @foreach (\App\Models\LanguageTest::STATUSES as $stat)
                                <option value="{{ $stat }}" @selected(old('status', $test->status) === $stat)>{{ $stat }}</option>
                            @endforeach
                        </select>
                        @error('status')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="description" class="field-label">Deskripsi</label>
                    <textarea id="description" name="description" rows="4"
                              placeholder="Jelaskan rangkaian tes, termasuk yang peserta terima..." class="field-input">{{ old('description', $test->description) }}</textarea>
                    @error('description')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="card flex flex-col gap-5 p-6">
                <h2 class="font-title text-title-lg text-on-surface">Waktu, Lokasi &amp; Kuota</h2>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="flex flex-col gap-1.5">
                        <label for="test_date" class="field-label">Tanggal Tes <span class="text-error">*</span></label>
                        <input id="test_date" name="test_date" type="date" required
                               value="{{ old('test_date', $test->test_date?->format('Y-m-d')) }}" class="field-input">
                        @error('test_date')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="start_time" class="field-label">Jam Mulai <span class="text-error">*</span></label>
                        <input id="start_time" name="start_time" type="time" required
                               value="{{ old('start_time', $test->start_time ? substr($test->start_time, 0, 5) : '') }}" class="field-input">
                        @error('start_time')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="location" class="field-label">Lokasi <span class="text-error">*</span></label>
                        <input id="location" name="location" type="text" required maxlength="150"
                               value="{{ old('location', $test->location) }}" placeholder="Contoh: Lab Bahasa Multimedia Lt. 2" class="field-input">
                        @error('location')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="registration_deadline" class="field-label">Batas Pendaftaran <span class="text-error">*</span></label>
                        <input id="registration_deadline" name="registration_deadline" type="date" required
                               value="{{ old('registration_deadline', $test->registration_deadline?->format('Y-m-d')) }}" class="field-input">
                        @error('registration_deadline')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="fee" class="field-label">Tarif (Rp) <span class="text-error">*</span></label>
                        <input id="fee" name="fee" type="number" required min="0" step="1000"
                               value="{{ old('fee', $test->fee ?? '') }}" placeholder="150000" class="field-input">
                        @error('fee')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="quota" class="field-label">Kuota Peserta <span class="text-error">*</span></label>
                        <input id="quota" name="quota" type="number" required min="0"
                               value="{{ old('quota', $test->quota ?? '') }}" placeholder="40" class="field-input">
                        @error('quota')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-3">
                <a href="{{ route('admin.language-tests.index') }}" class="btn-ghost">Batal</a>
                <button type="submit" class="btn-primary">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Jadwal Tes' }}
                </button>
            </div>
        </div>
    </form>
@endsection
