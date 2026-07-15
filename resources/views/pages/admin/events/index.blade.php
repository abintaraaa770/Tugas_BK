@extends('layouts.admin_layouts')

@section('title', 'Manajemen Event')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Manajemen Event</h1>
            <p class="text-sm text-gray-600">Kelola semua konser, pameran, festival, dan tiket acara Anda.</p>
        </div>
        <div class="flex flex-wrap gap-2 w-full sm:w-auto">
            <a href="{{ route('admin.events.export') }}" class="btn btn-outline flex-1 sm:flex-none flex items-center gap-2 border-gray-300 hover:border-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                    <polyline points="10 9 9 9 8 9"></polyline>
                </svg>
                Export Excel
            </a>
            <a href="{{ route('admin.events.create') }}" class="btn btn-primary shadow-md flex-1 sm:flex-none flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Tambah Event
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div class="alert alert-success shadow-lg">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error shadow-lg">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Filter Card -->
    <div class="card bg-white shadow border border-gray-100">
        <div class="card-body p-4 sm:p-6">
            <form action="{{ route('admin.events.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <!-- Search Input -->
                <div class="space-y-1">
                    <label for="search" class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Cari Event</label>
                    <input type="text" name="search" id="search" placeholder="Judul atau lokasi..." value="{{ request('search') }}" class="input input-bordered w-full h-11">
                </div>

                <!-- Category Filter -->
                <div class="space-y-1">
                    <label for="kategori_id" class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori</label>
                    <select name="kategori_id" id="kategori_id" class="select select-bordered w-full h-11">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('kategori_id') == $category->id ? 'selected' : '' }}>{{ $category->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Sort Filter -->
                <div class="space-y-1">
                    <label for="sort" class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Urutkan Tanggal</label>
                    <select name="sort" id="sort" class="select select-bordered w-full h-11">
                        <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>Terdekat (Ascending)</option>
                        <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Terjauh (Descending)</option>
                    </select>
                </div>

                <!-- Buttons -->
                <div class="flex gap-2 h-11">
                    <button type="submit" class="btn btn-neutral flex-1 h-full">Filter</button>
                    <a href="{{ route('admin.events.index') }}" class="btn btn-outline h-full">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Events List Card -->
    <div class="card bg-white shadow border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-zebra w-full">
                <thead>
                    <tr class="bg-gray-50 text-gray-700">
                        <th class="w-20">Gambar</th>
                        <th>Judul Event</th>
                        <th>Kategori</th>
                        <th>Tanggal & Waktu</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th class="text-center w-48">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td>
                                <img src="{{ $event->image_url }}" alt="{{ $event->judul }}" class="w-16 h-16 object-cover rounded-lg shadow-sm border border-gray-100">
                            </td>
                            <td>
                                <div class="font-bold text-gray-800">{{ $event->judul }}</div>
                                <div class="text-xs text-gray-500">{{ Str::limit($event->deskripsi, 60) }}</div>
                            </td>
                            <td>
                                <span class="badge badge-outline border-blue-200 text-blue-700 bg-blue-50/30">{{ $event->kategori->nama ?? 'Tidak Ada' }}</span>
                            </td>
                            <td class="font-medium text-gray-700 text-sm">
                                {{ \Carbon\Carbon::parse($event->tanggal_waktu)->locale('id')->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td class="text-sm text-gray-600">
                                {{ $event->lokasi }}
                            </td>
                            <td>
                                @php
                                    $status = $event->status;
                                    $badgeClass = 'badge-neutral';
                                    if ($status === 'Upcoming') $badgeClass = 'badge-info bg-sky-50 text-sky-700 border-sky-200';
                                    if ($status === 'Ongoing') $badgeClass = 'badge-success bg-emerald-50 text-emerald-700 border-emerald-200';
                                    if ($status === 'Completed') $badgeClass = 'badge-ghost bg-gray-100 text-gray-600 border-gray-300';
                                @endphp
                                <span class="badge {{ $badgeClass }} font-semibold text-xs py-2 px-3">{{ $status }}</span>
                            </td>
                            <td>
                                <div class="flex justify-center items-center gap-2">
                                    <!-- View Public -->
                                    <a href="{{ route('events.show', $event) }}" target="_blank" class="btn btn-square btn-ghost btn-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50" title="Lihat Halaman Publik">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                    </a>

                                    <!-- Edit -->
                                    <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-square btn-ghost btn-sm text-gray-600 hover:text-amber-600 hover:bg-amber-50" title="Edit Event">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('admin.events.destroy', $event) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus event ini? Semua tiket terkait juga akan terhapus.');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-square btn-ghost btn-sm text-gray-600 hover:text-red-600 hover:bg-red-50" title="Hapus Event">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                <line x1="10" y1="11" x2="10" y2="17"></line>
                                                <line x1="14" y1="11" x2="14" y2="17"></line>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-gray-500">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    <span class="font-semibold text-lg text-gray-700">Tidak ada event ditemukan</span>
                                    <p class="text-sm">Silakan buat event baru atau gunakan filter pencarian lainnya.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Section -->
        @if($events->hasPages())
            <div class="card-footer px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-center">
                {{ $events->appends(request()->except('page'))->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
