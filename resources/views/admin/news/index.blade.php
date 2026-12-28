@extends('layouts.admin')

@section('title', 'Kelola Berita')
@section('subtitle', 'Publikasikan dan perbarui berita Unit Bahasa')

@section('header-actions')
    <a href="{{ route('admin.news.create') }}" class="btn-primary"><x-icon name="plus" :size="18" /> Tambah Berita</a>
@endsection

@section('content')
    <div class="flex flex-col gap-5">
        <form method="GET" action="{{ route('admin.news.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex min-w-56 flex-col gap-1.5">
                <label for="q" class="field-label">Cari judul berita</label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-outline"><x-icon name="search" :size="18" /></span>
                    <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Ketik judul..." class="field-input pl-10">
                </div>
            </div>
            <button type="submit" class="btn-primary">Cari</button>
            @if ($q !== '')<a href="{{ route('admin.news.index') }}" class="btn-ghost">Reset</a>@endif
        </form>

        <div class="overflow-x-auto rounded-md border border-outline-variant border-t-2 border-t-accent bg-surface">
            <table class="w-full border-collapse text-left">
                <thead class="border-b border-outline-variant bg-surface-container">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface">Judul</th>
                        <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface">Tanggal Terbit</th>
                        <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface">Status</th>
                        <th scope="col" class="px-5 py-3.5 text-right font-label text-label-md text-on-surface">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($news as $item)
                        <tr class="transition-colors hover:bg-surface-container-low">
                            <td class="px-5 py-3.5">
                                <span class="font-title text-title-sm text-on-surface">{{ $item->title }}</span>
                                <div class="font-body text-body-sm text-on-surface-variant">/{{ $item->slug }}</div>
                            </td>
                            <td class="px-5 py-3.5 font-body text-body-md tabular-nums text-on-surface">{{ tanggal_indo($item->published_at) }}</td>
                            <td class="px-5 py-3.5">
                                <span class="badge {{ $item->is_published ? 'bg-success-container text-on-success-container' : 'bg-surface-container text-on-surface-variant' }}">
                                    {{ $item->is_published ? 'Terbit' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    <a href="{{ route('admin.news.edit', $item) }}" class="inline-flex items-center gap-1.5 rounded border border-outline-variant bg-surface px-3 py-1.5 font-label text-label-md text-on-surface hover:bg-surface-container">
                                        <x-icon name="edit" :size="16" /> Ubah
                                    </a>
                                    @include('partials.delete-confirm', ['action' => route('admin.news.destroy', $item), 'itemLabel' => $item->title])
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center font-body text-body-md text-on-surface-variant">Belum ada berita.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $news->links() }}</div>
    </div>
@endsection
