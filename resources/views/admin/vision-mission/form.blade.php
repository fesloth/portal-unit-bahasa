@extends('layouts.admin')

@section('title', 'Kelola Visi &amp; Misi')
@section('subtitle', 'Visi dan daftar misi yang tampil pada portal publik')

@section('content')
    <form method="POST" action="{{ route('admin.vision-mission.update') }}" class="max-w-4xl"
          x-data="{ missions: @js($missions ?: ['']) }">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-5">
            <div class="card flex flex-col gap-5 p-6">
                <div class="flex flex-col gap-1.5">
                    <label for="vision" class="field-label">Visi <span class="text-error">*</span></label>
                    <textarea id="vision" name="vision" rows="4" required class="field-input"
                              placeholder="Tuliskan visi Unit Bahasa...">{{ old('vision', $visionMission->vision) }}</textarea>
                    @error('vision')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="flex flex-col gap-3 border-t border-outline-variant pt-5">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <label class="field-label">Butir Misi <span class="text-error">*</span></label>
                        <button type="button" class="btn-secondary px-4 py-1.5 text-label-md"
                                @click="missions.push('')">
                            <x-icon name="plus" :size="16" /> Tambah Misi
                        </button>
                    </div>

                    <div class="flex flex-col gap-3">
                        <template x-for="(mission, index) in missions" :key="index">
                            <div class="flex items-start gap-2">
                                <span class="mt-2.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-accent font-label text-label-sm text-on-accent"
                                      x-text="index + 1"></span>
                                <textarea :name="'missions[' + index + ']'" rows="2" required
                                          x-model="missions[index]"
                                          class="field-input"
                                          :placeholder="'Misi nomor ' + (index + 1)"></textarea>
                                <button type="button" class="mt-1 shrink-0 text-error hover:opacity-70"
                                        x-show="missions.length > 1" @click="missions.splice(index, 1)"
                                        aria-label="Hapus misi">
                                    <x-icon name="trash" :size="18" />
                                </button>
                            </div>
                        </template>
                    </div>

                    @foreach ($errors->get('missions') as $message)
                        <p class="field-error">{{ $message }}</p>
                    @endforeach
                    @foreach ($errors->get('missions.*') as $messages)
                        @foreach ($messages as $message)
                            <p class="field-error">{{ $message }}</p>
                        @endforeach
                    @endforeach

                    <p class="font-body text-body-sm text-on-surface-variant">
                        Misi lama tetap tersimpan sampai Anda menekan Simpan Perubahan.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-3">
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
            </div>
        </div>
    </form>
@endsection
