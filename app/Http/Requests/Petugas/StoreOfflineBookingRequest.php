<?php

namespace App\Http\Requests\Petugas;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreOfflineBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && $user->isPetugas() && ! empty($user->museum_id);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $museumId = $this->user()?->museum_id;

        return [
            'booking_type' => ['required', 'string', Rule::in(['individu', 'rombongan'])],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'payment_method' => ['required', 'string', Rule::in(['cash', 'qris'])],
            'time_slot' => ['nullable', 'string', 'max:100'],

            // Mode Individu
            'ticket_id' => [
                Rule::requiredIf(fn () => $this->input('booking_type') === 'individu'),
                'nullable',
                'integer',
                Rule::exists('tickets', 'id')->where('museum_id', $museumId),
            ],
            'quantity' => [
                Rule::requiredIf(fn () => $this->input('booking_type') === 'individu'),
                'nullable',
                'integer',
                'min:1',
                'max:500',
            ],

            // Mode Rombongan
            'nama_rombongan' => [
                Rule::requiredIf(fn () => $this->input('booking_type') === 'rombongan'),
                'nullable',
                'string',
                'max:255',
            ],
            'jumlah_anggota' => [
                Rule::requiredIf(fn () => $this->input('booking_type') === 'rombongan'),
                'nullable',
                'integer',
                'min:1',
                'max:1000',
            ],
            'adult_ticket_id' => [
                'nullable',
                'integer',
                Rule::exists('tickets', 'id')->where('museum_id', $museumId),
            ],
            'child_ticket_id' => [
                'nullable',
                'integer',
                Rule::exists('tickets', 'id')->where('museum_id', $museumId),
            ],
            'adult_qty' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'child_qty' => ['nullable', 'integer', 'min:0', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'booking_type.required' => 'Pilih jenis pemesanan (Individu atau Rombongan).',
            'nama_lengkap.required' => 'Nama lengkap pengunjung/penanggung jawab wajib diisi.',
            'ticket_id.required' => 'Silakan pilih tipe tiket.',
            'ticket_id.exists' => 'Tiket yang dipilih tidak valid untuk museum tempat Anda bertugas.',
            'quantity.required' => 'Jumlah tiket wajib diisi.',
            'quantity.min' => 'Jumlah tiket minimal 1.',
            'nama_rombongan.required' => 'Nama rombongan wajib diisi untuk pemesanan rombongan.',
            'jumlah_anggota.required' => 'Jumlah anggota rombongan wajib diisi.',
            'adult_ticket_id.exists' => 'Tiket kategori Dewasa tidak valid untuk museum Anda.',
            'child_ticket_id.exists' => 'Tiket kategori Anak-anak tidak valid untuk museum Anda.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->input('booking_type') !== 'rombongan') {
                    return;
                }

                $adultQty = (int) $this->input('adult_qty', 0);
                $childQty = (int) $this->input('child_qty', 0);
                $totalTickets = $adultQty + $childQty;
                $jumlahAnggota = (int) $this->input('jumlah_anggota', 0);

                if ($totalTickets < 1) {
                    $validator->errors()->add('adult_qty', 'Masukkan minimal 1 tiket Dewasa atau Anak-anak untuk rombongan.');
                }

                if ($jumlahAnggota > 0 && $totalTickets !== $jumlahAnggota) {
                    $validator->errors()->add(
                        'jumlah_anggota',
                        "Jumlah anggota ({$jumlahAnggota}) harus sama dengan total tiket Dewasa + Anak-anak ({$totalTickets})."
                    );
                }

                $museumId = $this->user()?->museum_id;
                if ($adultQty > 0 && ! $this->filled('adult_ticket_id') && ! Ticket::where('museum_id', $museumId)->exists()) {
                    $validator->errors()->add('adult_ticket_id', 'Museum belum memiliki data tiket untuk kategori Dewasa.');
                }

                if ($childQty > 0 && ! $this->filled('child_ticket_id') && ! Ticket::where('museum_id', $museumId)->exists()) {
                    $validator->errors()->add('child_ticket_id', 'Museum belum memiliki data tiket untuk kategori Anak-anak.');
                }
            },
        ];
    }
}
