<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Museum;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketWebController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        $tickets = Ticket::with('museum')
            ->when(! $isSuperAdmin, function ($query) use ($user) {
                $query->where('museum_id', $user->museum_id);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('ticket_name', 'like', "%{$search}%")
                        ->orWhereHas('museum', function ($mq) use ($search) {
                            $mq->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->get();

        return view('admin.tickets.index', compact('tickets'));
    }

    public function create()
    {
        $user = $this->authorizeMuseumAdmin();

        if (! $this->hasAssignedMuseum($user)) {
            return redirect()->route('tickets.index')
                ->with('error', 'Akun Admin Anda belum terhubung dengan data museum. Silakan hubungi Super Admin.');
        }

        return view('admin.tickets.create', [
            'museums' => Museum::where('id', $user->museum_id)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $user = $this->authorizeMuseumAdmin();

        if (! $this->hasAssignedMuseum($user)) {
            return redirect()->route('tickets.index')
                ->with('error', 'Akun Admin Anda belum terhubung dengan data museum. Silakan hubungi Super Admin.');
        }

        Ticket::create($this->validateTicket($request, (int) $user->museum_id));

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Tiket berhasil ditambahkan untuk museum Anda.');
    }

    public function edit(Ticket $ticket)
    {
        $user = $this->authorizeMuseumAdmin($ticket);

        return view('admin.tickets.edit', [
            'ticket' => $ticket,
            'museums' => Museum::where('id', $user->museum_id)->get(),
        ]);
    }

    public function update(Request $request, Ticket $ticket)
    {
        $user = $this->authorizeMuseumAdmin($ticket);

        $ticket->update($this->validateTicket($request, (int) $user->museum_id));

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Tiket berhasil diperbarui!');
    }

    public function destroy(Ticket $ticket)
    {
        $this->authorizeMuseumAdmin($ticket);

        $ticket->delete();

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Tiket berhasil dihapus.');
    }

    private function authorizeMuseumAdmin(?Ticket $ticket = null)
    {
        $user = Auth::user();
        abort_if($user->isSuperAdmin(), 403, 'Super Admin hanya memiliki akses pemantauan data. Pengelolaan tiket dilakukan oleh Admin Museum.');
        abort_if($ticket && $ticket->museum_id !== $user->museum_id, 403, 'Anda tidak memiliki akses ke tiket museum ini.');

        return $user;
    }

    private function hasAssignedMuseum($user): bool
    {
        return (bool) $user->museum_id && Museum::where('id', $user->museum_id)->exists();
    }

    /**
     * @return array<string, mixed>
     */
    private function validateTicket(Request $request, int $museumId): array
    {
        $validated = $request->validate([
            'ticket_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'slot' => 'required|integer|min:1',
        ]);

        $validated['museum_id'] = $museumId;

        return $validated;
    }
}
