<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Kategori;
use App\Models\Tiket;
use App\Http\Requests\EventFormRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class EventController extends Controller
{
    /**
     * Export events list to Excel/CSV.
     */
    public function exportExcel()
    {
        $headers = [
            'Content-type'        => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename=events_export_' . date('Y-m-d') . '.csv',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0'
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel compatibility
            fputs($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Headers
            fputcsv($file, [
                'ID',
                'Judul Event',
                'Kategori',
                'Lokasi',
                'Tanggal & Waktu',
                'Status',
                'Total Tiket Terjual',
                'Total Pendapatan'
            ]);

            // Data
            $events = Event::with(['kategori', 'orders.detailOrders'])->get();

            foreach ($events as $event) {
                // Calculate sales and revenue
                $totalSold = 0;
                $totalRevenue = 0;
                
                foreach ($event->orders as $order) {
                    $totalRevenue += $order->total_harga;
                    $totalSold += $order->detailOrders->sum('jumlah');
                }

                fputcsv($file, [
                    $event->id,
                    $event->judul,
                    $event->kategori->nama ?? 'Tidak Ada',
                    $event->lokasi,
                    $event->tanggal_waktu->format('Y-m-d H:i'),
                    $event->status,
                    $totalSold,
                    'Rp ' . number_format($totalRevenue, 0, ',', '.')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Event::with(['kategori', 'tikets']);

        // Filter by kategori_id
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Search by judul or lokasi
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        // Sort by tanggal_waktu (default asc)
        $sort = $request->get('sort', 'asc');
        if (!in_array($sort, ['asc', 'desc'])) {
            $sort = 'asc';
        }
        $query->orderBy('tanggal_waktu', $sort);

        // Paginate 10 items per page
        $events = $query->paginate(10);

        // Fetch categories for filtering dropdown
        $categories = Kategori::all();

        return view('pages.admin.events.index', compact('events', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Kategori::all();
        return view('pages.admin.events.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EventFormRequest $request)
    {
        $validated = $request->validated();

        // Handle image upload
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('events', 'public');
        } else {
            $validated['gambar'] = 'konser.jpg';
        }

        // Add user_id
        $validated['user_id'] = auth()->id();

        // Create the event
        $event = Event::create($validated);

        // Create associated tickets
        if (!empty($validated['tikets'])) {
            foreach ($validated['tikets'] as $ticketData) {
                $event->tikets()->create($ticketData);
            }
        }

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        // Load the event with its relationships
        $event->load(['kategori', 'tikets']);

        // Load related events (same category, upcoming only, max 4, excluding current event)
        $relatedEvents = Event::where('kategori_id', $event->kategori_id)
            ->where('id', '!=', $event->id)
            ->upcoming()
            ->with('tikets')
            ->take(4)
            ->get()
            ->map(function ($ev) {
                $ev->tikets_min_harga = $ev->tikets->min('harga') ?? 0;
                return $ev;
            });

        return view('events.show', [
            'event' => $event,
            'relatedEvents' => $relatedEvents,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        $event->load('tikets');
        $categories = Kategori::all();
        $hasSales = $event->hasSales();

        return view('pages.admin.events.edit', compact('event', 'categories', 'hasSales'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EventFormRequest $request, Event $event)
    {
        $validated = $request->validated();
        $hasSales = $event->hasSales();

        // Check if event has sales and if tanggal_waktu changed
        if ($hasSales) {
            $submittedTime = Carbon::parse($validated['tanggal_waktu']);
            $currentTime = Carbon::parse($event->tanggal_waktu);
            if ($submittedTime->ne($currentTime)) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['tanggal_waktu' => 'Tanggal & waktu tidak dapat diubah karena tiket event ini sudah ada yang terjual.']);
            }
        }

        // Handle image update
        if ($request->hasFile('gambar')) {
            // Delete old image if it's not the default image
            if ($event->gambar && $event->gambar !== 'konser.jpg') {
                Storage::disk('public')->delete($event->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('events', 'public');
        } else {
            // Retain old image
            $validated['gambar'] = $event->gambar;
        }

        // Update event fields
        $event->update($validated);

        // Handle tickets update/creation/deletion
        if (!empty($validated['tikets'])) {
            $submittedTicketIds = [];

            foreach ($validated['tikets'] as $ticketData) {
                if (!empty($ticketData['id'])) {
                    // Update existing ticket
                    $tiket = Tiket::find($ticketData['id']);
                    if ($tiket && $tiket->event_id === $event->id) {
                        $tiket->update($ticketData);
                        $submittedTicketIds[] = $tiket->id;
                    }
                } else {
                    // Create new ticket
                    $newTicket = $event->tikets()->create($ticketData);
                    $submittedTicketIds[] = $newTicket->id;
                }
            }

            // Delete removed tickets only if there are no sales
            if (!$hasSales) {
                $event->tikets()->whereNotIn('id', $submittedTicketIds)->delete();
            }
        }

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        // Check if event has sales
        if ($event->hasSales()) {
            return redirect()->route('admin.events.index')->with('error', 'Event tidak dapat dihapus karena tiket sudah ada yang terjual.');
        }

        // Delete image from storage if it's not the default image
        if ($event->gambar && $event->gambar !== 'konser.jpg') {
            Storage::disk('public')->delete($event->gambar);
        }

        // Delete event (associated tickets will be deleted due to cascade or manual delete)
        $event->tikets()->delete();
        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dihapus.');
    }
}