@extends('layouts.admin_layouts')

@section('title', 'Tambah Event Baru')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    <!-- Back Button & Header -->
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.events.index') }}" class="btn btn-outline btn-square btn-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Tambah Event</h1>
            <p class="text-sm text-gray-600">Buat event konser atau acara seni baru.</p>
        </div>
    </div>

    <!-- Validation Error Alert -->
    @if($errors->any())
        <div class="alert alert-error shadow-lg">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <div class="text-left">
                    <span class="font-bold">Ada kesalahan pada input Anda:</span>
                    <ul class="list-disc list-inside text-xs mt-1 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Event Detail Card -->
        <div class="card bg-white shadow border border-gray-100">
            <div class="card-body gap-6">
                <h2 class="text-xl font-bold text-gray-800 border-b pb-3">Informasi Event</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Judul Event -->
                    <div class="space-y-2">
                        <label class="block">
                            <span class="text-sm font-medium text-gray-700">Judul Event</span>
                            <span class="text-error">*</span>
                        </label>
                        <input type="text" name="judul" value="{{ old('judul') }}" required placeholder="Contoh: Konser Rock Kebangsaan" class="input input-bordered w-full @error('judul') input-error @enderror">
                        @error('judul') <span class="text-xs text-error block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Kategori -->
                    <div class="space-y-2">
                        <label class="block">
                            <span class="text-sm font-medium text-gray-700">Kategori Event</span>
                            <span class="text-error">*</span>
                        </label>
                        <select name="kategori_id" required class="select select-bordered w-full @error('kategori_id') select-error @enderror">
                            <option value="" disabled selected>Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('kategori_id') == $category->id ? 'selected' : '' }}>{{ $category->nama }}</option>
                            @endforeach
                        </select>
                        @error('kategori_id') <span class="text-xs text-error block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Lokasi -->
                    <div class="space-y-2">
                        <label class="block">
                            <span class="text-sm font-medium text-gray-700">Lokasi</span>
                            <span class="text-error">*</span>
                        </label>
                        <input type="text" name="lokasi" value="{{ old('lokasi') }}" required placeholder="Contoh: Stadion Gelora Bung Karno" class="input input-bordered w-full @error('lokasi') input-error @enderror">
                        @error('lokasi') <span class="text-xs text-error block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Tanggal & Waktu -->
                    <div class="space-y-2">
                        <label class="block">
                            <span class="text-sm font-medium text-gray-700">Tanggal & Waktu</span>
                            <span class="text-error">*</span>
                        </label>
                        <input type="datetime-local" name="tanggal_waktu" value="{{ old('tanggal_waktu') }}" required class="input input-bordered w-full @error('tanggal_waktu') input-error @enderror">
                        @error('tanggal_waktu') <span class="text-xs text-error block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Upload Gambar -->
                    <div class="space-y-2 md:col-span-2">
                        <label class="block">
                            <span class="text-sm font-medium text-gray-700">Gambar Banner Event</span>
                            <span class="text-gray-500 font-normal">(Maksimal 2MB, format JPG/JPEG/PNG)</span>
                        </label>
                        <input type="file" name="gambar" id="gambarInput" accept="image/png, image/jpeg, image/jpg" class="file-input file-input-bordered w-full @error('gambar') file-input-error @enderror">
                        @error('gambar') <span class="text-xs text-error block">{{ $message }}</span> @enderror
                        
                        <!-- Image Preview Container -->
                        <div id="imagePreviewContainer" class="hidden mt-4">
                            <p class="text-xs font-semibold text-gray-500 mb-2">Preview Banner:</p>
                            <img id="imagePreview" src="#" alt="Preview Gambar" class="h-48 object-cover rounded-lg border shadow-sm">
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="space-y-2 md:col-span-2">
                        <label class="block">
                            <span class="text-sm font-medium text-gray-700">Deskripsi Event</span>
                            <span class="text-error">*</span>
                        </label>
                        <textarea name="deskripsi" rows="5" required placeholder="Jelaskan detail detail mengenai event, lineup artis, jadwal penukaran tiket, dll..." class="textarea textarea-bordered w-full @error('deskripsi') textarea-error @enderror">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi') <span class="text-xs text-error block">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Ticket Section Card -->
        <div class="card bg-white shadow border border-gray-100">
            <div class="card-body gap-6">
                <div class="flex justify-between items-center border-b pb-3">
                    <h2 class="text-xl font-bold text-gray-800">Manajemen Tiket</h2>
                    <button type="button" id="addTicketBtn" class="btn btn-neutral btn-sm flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        Tambah Tiket
                    </button>
                </div>

                <!-- Dynamic Ticket Container -->
                <div id="ticketContainer" class="space-y-4">
                    <!-- Ticket Cards rendered here by Javascript -->
                </div>
            </div>
        </div>

        <!-- Action Submit Buttons -->
        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.events.index') }}" class="btn btn-ghost">Batal</a>
            <button type="submit" class="btn btn-primary px-8">Simpan Event</button>
        </div>
    </form>
</div>

<!-- JavaScript for Dynamic Tickets and Image Preview -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ticketContainer = document.getElementById('ticketContainer');
        const addTicketBtn = document.getElementById('addTicketBtn');
        const gambarInput = document.getElementById('gambarInput');
        const imagePreviewContainer = document.getElementById('imagePreviewContainer');
        const imagePreview = document.getElementById('imagePreview');

        let ticketIndex = 0;

        // Image Preview Handler
        gambarInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    imagePreview.setAttribute('src', e.target.result);
                    imagePreviewContainer.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            } else {
                imagePreviewContainer.classList.add('hidden');
                imagePreview.setAttribute('src', '#');
            }
        });

        // Function to create ticket card HTML
        function addTicketCard(tipe = 'reguler', harga = '', stok = '', id = null) {
            const card = document.createElement('div');
            card.className = 'ticket-card card bg-gray-50 border border-gray-200 shadow-sm relative overflow-hidden';
            card.dataset.index = ticketIndex;

            card.innerHTML = `
                <div class="card-body p-4 sm:p-5">
                    <div class="flex justify-between items-center border-b border-gray-200 pb-2 mb-4">
                        <span class="text-sm font-bold text-gray-700 uppercase tracking-wider">Tiket #${ticketIndex + 1}</span>
                        <button type="button" class="remove-ticket-btn btn btn-circle btn-ghost btn-xs text-red-500 hover:bg-red-50" title="Hapus Tiket">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <!-- Tipe Tiket -->
                        <div class="space-y-2">
                            <label class="block">
                                <span class="text-xs font-semibold text-gray-500">Tipe Tiket</span>
                                <span class="text-error">*</span>
                            </label>
                            <select name="tikets[${ticketIndex}][tipe]" required class="select select-bordered select-sm w-full">
                                <option value="reguler" ${tipe === 'reguler' ? 'selected' : ''}>Reguler</option>
                                <option value="premium" ${tipe === 'premium' ? 'selected' : ''}>Premium</option>
                            </select>
                        </div>

                        <!-- Harga Tiket -->
                        <div class="space-y-2">
                            <label class="block">
                                <span class="text-xs font-semibold text-gray-500">Harga (Rp)</span>
                                <span class="text-error">*</span>
                            </label>
                            <input type="number" name="tikets[${ticketIndex}][harga]" value="${harga}" min="0" required placeholder="Contoh: 150000" class="input input-bordered input-sm w-full">
                        </div>

                        <!-- Stok Tiket -->
                        <div class="space-y-2">
                            <label class="block">
                                <span class="text-xs font-semibold text-gray-500">Stok</span>
                                <span class="text-error">*</span>
                            </label>
                            <input type="number" name="tikets[${ticketIndex}][stok]" value="${stok}" min="0" required placeholder="Contoh: 100" class="input input-bordered input-sm w-full">
                        </div>
                    </div>
                </div>
            `;

            // Append card
            ticketContainer.appendChild(card);

            // Bind click event to remove button
            card.querySelector('.remove-ticket-btn').addEventListener('click', function () {
                const ticketCards = ticketContainer.querySelectorAll('.ticket-card');
                if (ticketCards.length > 1) {
                    card.remove();
                    reorderTicketNumbers();
                } else {
                    alert('Event wajib memiliki minimal 1 tiket.');
                }
            });

            ticketIndex++;
        }

        // Reorder ticket header number labels
        function reorderTicketNumbers() {
            const ticketCards = ticketContainer.querySelectorAll('.ticket-card');
            ticketCards.forEach((card, index) => {
                const label = card.querySelector('.uppercase');
                if (label) {
                    label.textContent = `Tiket #${index + 1}`;
                }
            });
        }

        // Trigger on add ticket button click
        addTicketBtn.addEventListener('click', function () {
            addTicketCard();
        });

        // Seed with old input if validation failed, otherwise add 1 ticket by default
        @if(old('tikets'))
            @foreach(old('tikets') as $ticket)
                addTicketCard(
                    "{{ $ticket['tipe'] ?? 'reguler' }}",
                    "{{ $ticket['harga'] ?? '' }}",
                    "{{ $ticket['stok'] ?? '' }}"
                );
            @endforeach
        @else
            // Add 1 default ticket
            addTicketCard();
        @endif
    });
</script>
@endsection
