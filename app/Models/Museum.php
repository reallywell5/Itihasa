<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Museum extends Model
{
    use HasFactory;

    protected $table = 'museums';

    protected $fillable = [
        'name',
        'category',
        'status', // active, renovation, inactive
        'address',
        'latitude',
        'longitude',
        'description',
        'image',
        'opening_time',
        'closing_time',
        'facilities',
        'operational_hours',
        'time_slots',
    ];

    protected $casts = [
        'facilities' => 'array',
        'operational_hours' => 'array',
        'time_slots' => 'array',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    /**
     * Hitung jarak (km) ke museum lain menggunakan rumus Haversine.
     * Mengembalikan null jika salah satu museum belum memiliki koordinat.
     */
    public function distanceTo(self $other): ?float
    {
        if ($this->latitude === null || $this->longitude === null || $other->latitude === null || $other->longitude === null) {
            return null;
        }

        $earthRadiusKm = 6371.0;
        $dLat = deg2rad($other->latitude - $this->latitude);
        $dLon = deg2rad($other->longitude - $this->longitude);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($this->latitude)) * cos(deg2rad($other->latitude))
            * sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadiusKm * $c, 1);
    }

    public function isActive(): bool
    {
        return empty($this->status) || $this->status === 'active';
    }

    public function isUnderRenovation(): bool
    {
        return $this->status === 'renovation';
    }

    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Dapatkan daftar sesi kunjungan (time slots) aktif museum.
     * Mengembalikan sesi kustom jika sudah dikonfigurasi admin,
     * atau 3 sesi standar default jika belum diset.
     *
     * @return array<int, array{label: string, start: string, end: string, time: string, description: string}>
     */
    public function getTimeSlots(): array
    {
        if (! empty($this->time_slots) && is_array($this->time_slots)) {
            $slots = array_values(array_filter($this->time_slots, function ($s) {
                return ! empty($s['time']) || (! empty($s['start']) && ! empty($s['end']));
            }));

            if (! empty($slots)) {
                return array_map(function ($s) {
                    $time = ! empty($s['time'])
                        ? $s['time']
                        : trim(($s['start'] ?? '').' - '.($s['end'] ?? ''));

                    return [
                        'label' => $s['label'] ?? 'Sesi Kunjungan',
                        'start' => $s['start'] ?? '',
                        'end' => $s['end'] ?? '',
                        'time' => $time,
                        'description' => $s['description'] ?? '',
                    ];
                }, $slots);
            }
        }

        return self::defaultTimeSlots();
    }

    /**
     * 3 Sesi Kunjungan default aplikasi Itihasa.
     *
     * @return array<int, array{label: string, start: string, end: string, time: string, description: string}>
     */
    public static function defaultTimeSlots(): array
    {
        return [
            [
                'label' => 'Sesi Pagi',
                'start' => '08:30',
                'end' => '11:00',
                'time' => '08:30 - 11:00',
                'description' => 'Sirkulasi udara segar & kuota lengang',
            ],
            [
                'label' => 'Sesi Siang',
                'start' => '11:30',
                'end' => '14:00',
                'time' => '11:30 - 14:00',
                'description' => 'Pencahayaan galeri optimal',
            ],
            [
                'label' => 'Sesi Sore',
                'start' => '14:00',
                'end' => '16:30',
                'time' => '14:00 - 16:30',
                'description' => 'Suasana tenang & tur senja',
            ],
        ];
    }

    // Relasi
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function adminUser()
    {
        return $this->hasOne(User::class)->where('role', 'admin');
    }

    public function staffUsers()
    {
        return $this->hasMany(User::class)->where('role', 'staff');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function galleries()
    {
        return $this->hasMany(MuseumGallery::class)->orderBy('order');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getAverageRatingAttribute()
    {
        return round($this->reviews()->avg('rating'), 1) ?? 0;
    }

    public function getTotalReviewsAttribute()
    {
        return $this->reviews()->count();
    }

    public function lowestTicketPrice()
    {
        return $this->tickets()->min('price');
    }

    // === JADWAL OPERASIONAL PER HARI ===

    public static function dayKeys(): array
    {
        return ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];
    }

    public static function dayLabels(): array
    {
        return [
            'senin' => 'Senin',
            'selasa' => 'Selasa',
            'rabu' => 'Rabu',
            'kamis' => 'Kamis',
            'jumat' => 'Jumat',
            'sabtu' => 'Sabtu',
            'minggu' => 'Minggu',
        ];
    }

    public function scheduleForDate($date): ?array
    {
        $date = $date instanceof Carbon ? $date : Carbon::parse($date);
        $dayKey = self::dayKeys()[$date->dayOfWeekIso - 1];

        if (! empty($this->operational_hours) && isset($this->operational_hours[$dayKey])) {
            return $this->operational_hours[$dayKey];
        }

        // Fallback jika operational_hours belum diatur tapi ada opening_time dan closing_time
        if ($this->opening_time && $this->closing_time) {
            return [
                'closed' => false,
                'sessions' => [
                    ['open' => substr($this->opening_time, 0, 5), 'close' => substr($this->closing_time, 0, 5)],
                ],
            ];
        }

        return null;
    }

    public function specialDates()
    {
        return $this->hasMany(MuseumSpecialDate::class);
    }

    public function promos()
    {
        return $this->hasMany(Promo::class);
    }

    public function specialDateFor($date): ?MuseumSpecialDate
    {
        $formattedDate = $date instanceof Carbon ? $date->toDateString() : Carbon::parse($date)->toDateString();

        return $this->specialDates()->whereDate('date', $formattedDate)->first();
    }

    /**
     * Apakah museum libur TOTAL di tanggal ini (dipakai untuk booking & badge Home,
     * tidak peduli jam istirahat di tengah hari).
     */
    public function isClosedOnDate($date): bool
    {
        $formattedDate = $date instanceof Carbon ? $date->toDateString() : Carbon::parse($date)->toDateString();

        // Cek hari libur / tutup khusus (Blackout Date)
        $specialDate = $this->specialDates()->whereDate('date', $formattedDate)->first();
        if ($specialDate) {
            return (bool) $specialDate->is_closed;
        }

        $schedule = $this->scheduleForDate($date);

        // Data belum diisi sama sekali -> anggap libur demi keamanan (cegah booking ke jadwal tidak jelas)
        if (! $schedule) {
            return true;
        }

        return (bool) ($schedule['closed'] ?? false);
    }

    /**
     * Daftar sesi jam buka di tanggal ini (kosong kalau libur).
     */
    public function sessionsForDate($date): array
    {
        $schedule = $this->scheduleForDate($date);

        if (! $schedule || ($schedule['closed'] ?? true)) {
            return [];
        }

        return $schedule['sessions'] ?? [];
    }

    /**
     * Rentang jam operasional keseluruhan di hari itu (dari sesi pertama buka
     * sampai sesi terakhir tutup) -- dipakai untuk badge Home & validasi booking
     * hari ini, supaya jam istirahat di tengah tetap dianggap "buka".
     */
    public function operatingBoundsForDate($date): ?array
    {
        $sessions = $this->sessionsForDate($date);

        if (empty($sessions)) {
            return null;
        }

        return [
            'open' => $sessions[0]['open'],
            'close' => end($sessions)['close'],
        ];
    }

    public function isOpenAt($date, ?string $time = null): bool
    {
        $time = $time ?? now()->format('H:i');

        foreach ($this->sessionsForDate($date) as $session) {
            if ($time >= $session['open'] && $time <= $session['close']) {
                return true;
            }
        }

        return false;
    }

    public function nextOpening($from = null): ?array
    {
        $from = $from ? Carbon::parse($from) : now();

        for ($i = 0; $i <= 7; $i++) {
            $date = $from->copy()->addDays($i);
            $bounds = $this->operatingBoundsForDate($date);

            if (! $bounds) {
                continue;
            }

            if ($i === 0) {
                // Hari ini: cuma valid kalau jam bukanya masih di depan (belum lewat)
                if ($from->format('H:i') < $bounds['open']) {
                    return ['date' => $date, 'time' => $bounds['open'], 'is_today' => true];
                }

                continue;
            }

            return ['date' => $date, 'time' => $bounds['open'], 'is_today' => false];
        }

        return null;
    }
}
