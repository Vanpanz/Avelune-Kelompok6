<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateReservationRequest;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AdminController extends Controller
{
    public function bookings(): View
    {
        $reservations = Reservation::query()
            ->where('status', '!=', 'cancelled')
            ->latest()
            ->paginate(8);

        return view('Admin.bookings', compact('reservations'));
    }

    public function availableRooms(): View
    {
        $rooms = Room::query()
            ->orderBy('room_number')
            ->paginate(8);

        return view('Admin.available', compact('rooms'));
    }

    public function cancelledRooms(): View
    {
        $reservations = Reservation::query()
            ->where('status', 'cancelled')
            ->latest()
            ->paginate(8);

        return view('Admin.cancel', compact('reservations'));
    }

    public function showBooking(Reservation $reservation): View
    {
        return view('Admin.reservations.show', compact('reservation'));
    }

    public function editBooking(Reservation $reservation): View
    {
        return view('Admin.reservations.edit', compact('reservation'));
    }

    public function updateBooking(UpdateReservationRequest $request, Reservation $reservation): RedirectResponse
    {
        $reservation->update($request->validated());

        $destination = $reservation->status === 'cancelled'
            ? 'admin.cancelled-room'
            : 'admin.bookings';

        return redirect()
            ->route($destination)
            ->with('success', 'Booking updated successfully.');
    }

    public function deleteBooking(Reservation $reservation): RedirectResponse
    {
        $destination = $reservation->status === 'cancelled'
            ? 'admin.cancelled-room'
            : 'admin.bookings';

        $reservation->delete();

        return redirect()
            ->route($destination)
            ->with('success', 'Booking deleted permanently.');
    }
}
