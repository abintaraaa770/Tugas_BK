<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kategori_id',
        'judul',
        'deskripsi',
        'lokasi',
        'gambar',
        'tanggal_waktu',
    ];

    protected $casts = [
        'tanggal_waktu' => 'datetime',
    ];

    public function tikets()
    {
        return $this->hasMany(Tiket::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Task 2.1.3: Accessor for Status
    public function getStatusAttribute()
    {
        $now = now();
        $eventTime = $this->tanggal_waktu;

        if ($eventTime > $now) {
            return 'Upcoming';
        }

        // Ongoing if starting in the last 3 hours
        if ($eventTime <= $now && $eventTime >= $now->copy()->subHours(3)) {
            return 'Ongoing';
        }

        return 'Completed';
    }

    // Task 2.1.4: Helper Method hasSales
    public function hasSales()
    {
        return $this->orders()->exists();
    }

    // Task 2.1.5: Query Scopes
    public function scopeUpcoming($query)
    {
        return $query->where('tanggal_waktu', '>', now());
    }

    public function scopeOngoing($query)
    {
        return $query->whereBetween('tanggal_waktu', [now()->subHours(3), now()]);
    }

    public function scopeCompleted($query)
    {
        return $query->where('tanggal_waktu', '<', now()->subHours(3));
    }

    // Task 2.1.6: Image URL Accessor
    public function getImageUrlAttribute()
    {
        if (filter_var($this->gambar, FILTER_VALIDATE_URL)) {
            return $this->gambar;
        }

        if ($this->gambar && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->gambar)) {
            return \Illuminate\Support\Facades\Storage::url($this->gambar);
        }

        return \Illuminate\Support\Facades\Storage::url('konser.jpg');
    }
}
