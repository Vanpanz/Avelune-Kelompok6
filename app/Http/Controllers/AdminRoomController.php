<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveRoomRequest;
use App\Models\Room;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AdminRoomController extends Controller
{
    public function create(): View
    {
        return view('Admin.rooms.form', ['room' => new Room]);
    }

    public function store(SaveRoomRequest $request): RedirectResponse
    {
        Room::create($request->validated());

        return redirect()
            ->route('admin.available-room')
            ->with('success', 'Room created successfully.');
    }

    public function show(Room $room): View
    {
        return view('Admin.rooms.show', compact('room'));
    }

    public function edit(Room $room): View
    {
        return view('Admin.rooms.form', compact('room'));
    }

    public function update(SaveRoomRequest $request, Room $room): RedirectResponse
    {
        $room->update($request->validated());

        return redirect()
            ->route('admin.available-room')
            ->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $room->delete();

        return redirect()
            ->route('admin.available-room')
            ->with('success', 'Room deleted permanently.');
    }
}
