<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'nama_penanggung_jawab',
        'nama_rombongan',
        'jumlah_anggota',
        'kota_asal',
        'no_hp',
        'ticket_id',
        'museum_id',
        'promo_id',
        'promo_code',
        'discount_amount',
        'visit_date',
        'time_slot',
        'adult_qty',
        'student_qty',
        'child_qty',
        'total_price',
        'status',
        'reschedule_count',
        'original_visit_date',
        'ticket_summary',
        'is_rombongan',
        'is_offline',
        'manifest',
        'cancellation_reason',
        'cancelled_at',
    ];

    protected $casts = [
        'manifest' => 'array',
        'is_rombongan' => 'boolean',
        'is_offline' => 'boolean',
        'cancelled_at' => 'datetime',
        'discount_amount' => 'integer',
        'reschedule_count' => 'integer',
        'original_visit_date' => 'date',
    ];

    /**
     * Cek apakah booking dapat diubah jadwal kunjungannya (Kebijakan Reschedule Mandiri: H-1 & Max 1x).
     */
    public function isReschedulable(): bool
    {
        if ($this->status !== 'confirmed') {
            return false;
        }

        if ((int) $this->reschedule_count >= 1) {
            return false;
        }

        if (! $this->visit_date) {
            return false;
        }

        $visit = Carbon::parse($this->visit_date)->startOfDay();
        $tomorrow = Carbon::tomorrow()->startOfDay();

        // Minimal H-1: Tanggal kunjungan lama harus besok atau setelahnya
        return $visit->greaterThanOrEqualTo($tomorrow);
    }

    public function promo()
    {
        return $this->belongsTo(Promo::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function museum()
    {
        return $this->belongsTo(Museum::class);
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function getTicketItemsAttribute(): array
    {
        $items = json_decode($this->ticket_summary ?? '[]', true);
        if (is_array($items) && ! empty($items)) {
            return array_map(function ($item) {
                return [
                    'ticket_name' => $item['ticket_name'] ?? 'Tiket Museum',
                    'qty' => (int) ($item['qty'] ?? 1),
                    'price' => (int) ($item['price'] ?? 0),
                    'subtotal' => (int) (($item['qty'] ?? 1) * ($item['price'] ?? 0)),
                ];
            }, $items);
        }

        $fallback = [];
        if ($this->adult_qty > 0) {
            $fallback[] = [
                'ticket_name' => 'Dewasa',
                'qty' => (int) $this->adult_qty,
                'price' => 0,
                'subtotal' => 0,
            ];
        }
        if ($this->student_qty > 0) {
            $fallback[] = [
                'ticket_name' => 'Pelajar',
                'qty' => (int) $this->student_qty,
                'price' => 0,
                'subtotal' => 0,
            ];
        }
        if ($this->child_qty > 0) {
            $fallback[] = [
                'ticket_name' => 'Anak-anak',
                'qty' => (int) $this->child_qty,
                'price' => 0,
                'subtotal' => 0,
            ];
        }

        return $fallback;
    }
}
