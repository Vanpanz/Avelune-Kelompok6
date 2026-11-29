<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function store(StoreReservationRequest $request): RedirectResponse
    {
        Reservation::create([
            ...$request->validated(),
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('profiles')
            ->with('success', 'Your reservation request has been received.');
    }

    public function cancel(Request $request, Reservation $reservation): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user instanceof User, 401);

        $ownedReservation = $user->reservations()
            ->whereKey($reservation->getKey())
            ->firstOrFail();

        abort_unless($ownedReservation->status === 'pending', 403);

        $ownedReservation->update(['status' => 'cancelled']);

        return redirect()
            ->route('profiles')
            ->with('success', 'Reservation cancelled successfully.');
    }
}
