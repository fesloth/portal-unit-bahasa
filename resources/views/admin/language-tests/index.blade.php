@extends('layouts.admin')

@section('title', 'Kelola Jadwal Tes Bahasa')
@section('subtitle', 'Tambah, ubah, dan hapus jadwal tes serta informasi tarif')

@section('header-actions')
    <a href="{{ route('admin.language-tests.create') }}" class="btn-primary">
        <x-icon name="plus" :size="18" /> Tambah Jadwal Tes
    </a>
@endsection

@section('content')
    <div class="flex flex-col gap-5">
        <form method="GET" action="{{ route('admin.language-tests.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex min-w-56 flex-col gap-1.5">
                <label for="q" class="field-label">Cari nama tes atau lokasi</label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-outline"><x-icon name="search" :size="18" /></span>
                    <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Ketik kata kunci..." class="field-input pl-10">
                </div>
            </div>
            <button type="submit" class="btn-primary">Cari</button>
            @if ($q !== '')
                <a href="{{ route('admin.language-tests.index') }}" class="btn-ghost">Reset</a>
            @endif
        </form>

        <div class="overflow-x-auto rounded-md border border-outline-variant border-t-2 border-t-accent bg-surface">
            <table class="w-full border-collapse text-left">
                <thead class="border-b border-outline-variant bg-surface-container">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface">Nama Tes</th>
                        <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface">Tanggal &amp; Jam</th>
                        <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface">Lokasi</th>
                        <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface">Tarif / Kuota</th>
                        <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface">Status</th>
                        <th scope="col" class="px-5 py-3.5 text-right font-label text-label-md text-on-surface">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($tests as $test)
                        <tr class="transition-colors hover:bg-surface-container-low">
                            <td class="px-5 py-3.5">
                                <span class="font-title text-title-sm text-on-surface">{{ $test->name }}</span>
                                <div class="font-body text-body-sm text-on-surface-variant">{{ $test->test_type }} • {{ $test->language }}</div>
                            </td>
                            <td class="px-5 py-3.5 font-body text-body-md tabular-nums text-on-surface">
                                {{ $test->formatted_date }}
                                <div class="text-body-sm text-on-surface-variant">{{ $test->formatted_time }}</div>
                            </td>
                            <td class="px-5 py-3.5 font-body text-body-md text-on-surface-variant">{{ $test->location }}</td>
                            <td class="px-5 py-3.5 font-body text-body-md text-on-surface">
                                <span class="font-title text-title-sm text-primary tabular-nums">{{ $test->fee_formatted }}</span>
                                <div class="text-body-sm text-on-surface-variant">Kuota {{ $test->quota }}</div>
                            </td>
                            <td class="px-5 py-3.5">@include('partials.badge-status', ['status' => $test->status])</td>
                            <td class="px-5 py-3.5">
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    <a href="{{ route('admin.language-tests.edit', $test) }}"
                                       class="inline-flex items-center gap-1.5 rounded border border-outline-variant bg-surface px-3 py-1.5 font-label text-label-md text-on-surface transition-colors hover:bg-surface-container">
                                        <x-icon name="edit" :size="16" /> Ubah
                                    </a>
                                    @include('partials.delete-confirm', [
                                        'action' => route('admin.language-tests.destroy', $test),
                                        'itemLabel' => $test->name,
                                    ])
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center font-body text-body-md text-on-surface-variant">
                                @if ($q !== '')
                                    Tidak ada jadwal tes yang cocok dengan pencarian “{{ $q }}”.
                                @else
                                    Belum ada jadwal tes. Tambahkan jadwal pertama.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $tests->links() }}</div>
    </div>
@endsection
