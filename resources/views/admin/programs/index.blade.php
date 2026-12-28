@extends('layouts.admin')

@section('title', 'Kelola Program Bahasa')
@section('subtitle', 'Daftar program pembelajaran bahasa yang ditampilkan ke publik')

@section('header-actions')
    <a href="{{ route('admin.study-programs.create') }}" class="btn-primary"><x-icon name="plus" :size="18" /> Tambah Program</a>
@endsection

@section('content')
    <div class="flex flex-col gap-5">
        <div class="overflow-x-auto rounded-md border border-outline-variant border-t-2 border-t-accent bg-surface">
            <table class="w-full border-collapse text-left">
                <thead class="border-b border-outline-variant bg-surface-container">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface">Nama Program</th>
                        <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface">Level</th>
                        <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface">Durasi</th>
                        <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface">Status</th>
                        <th scope="col" class="px-5 py-3.5 text-right font-label text-label-md text-on-surface">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($programs as $program)
                        <tr class="transition-colors hover:bg-surface-container-low">
                            <td class="px-5 py-3.5">
                                <span class="font-title text-title-sm text-on-surface">{{ $program->name }}</span>
                                <div class="font-body text-body-sm text-on-surface-variant">/{{ $program->slug }}</div>
                            </td>
                            <td class="px-5 py-3.5 font-body text-body-md text-on-surface-variant">{{ $program->level ?? '-' }}</td>
                            <td class="px-5 py-3.5 font-body text-body-md text-on-surface-variant">{{ $program->duration ?? '-' }}</td>
                            <td class="px-5 py-3.5">
                                <span class="badge {{ $program->is_active ? 'bg-success-container text-on-success-container' : 'bg-surface-container text-on-surface-variant' }}">
                                    {{ $program->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    <a href="{{ route('admin.study-programs.edit', $program) }}" class="inline-flex items-center gap-1.5 rounded border border-outline-variant bg-surface px-3 py-1.5 font-label text-label-md text-on-surface hover:bg-surface-container">
                                        <x-icon name="edit" :size="16" /> Ubah
                                    </a>
                                    @include('partials.delete-confirm', ['action' => route('admin.study-programs.destroy', $program), 'itemLabel' => $program->name])
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center font-body text-body-md text-on-surface-variant">Belum ada program.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $programs->links() }}</div>
    </div>
@endsection
