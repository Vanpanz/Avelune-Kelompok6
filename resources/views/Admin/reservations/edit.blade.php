<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Booking</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen bg-[#F3F4F6] pb-12 font-inter text-gray-800 antialiased">
    @include('components.navbaradmin')

    <main class="mx-auto max-w-[1000px] px-4 pt-8 sm:px-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Edit Booking</h1>
            <p class="mt-1 text-xs text-gray-500">Update booking information and status</p>
        </div>

        <form method="POST" action="{{ route('admin.bookings.update', $reservation) }}" class="space-y-6 rounded-lg border border-gray-200/80 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <label class="text-sm font-medium text-gray-700">Guest name
                    <input name="guest_name" value="{{ old('guest_name', $reservation->guest_name) }}" required maxlength="255" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#2B433E] focus:outline-none focus:ring-1 focus:ring-[#2B433E]">
                </label>
                <label class="text-sm font-medium text-gray-700">Contact
                    <input name="contact" value="{{ old('contact', $reservation->contact) }}" required maxlength="255" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#2B433E] focus:outline-none focus:ring-1 focus:ring-[#2B433E]">
                </label>
                <label class="text-sm font-medium text-gray-700">Room
                    <input name="room_name" value="{{ old('room_name', $reservation->room_name) }}" required maxlength="255" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#2B433E] focus:outline-none focus:ring-1 focus:ring-[#2B433E]">
                </label>
                <label class="text-sm font-medium text-gray-700">Guests
                    <input type="number" name="guest_count" value="{{ old('guest_count', $reservation->guest_count) }}" required min="1" max="100" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#2B433E] focus:outline-none focus:ring-1 focus:ring-[#2B433E]">
                </label>
                <label class="text-sm font-medium text-gray-700">Check-in
                    <input type="date" name="check_in" value="{{ old('check_in', $reservation->check_in?->format('Y-m-d')) }}" required class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#2B433E] focus:outline-none focus:ring-1 focus:ring-[#2B433E]">
                </label>
                <label class="text-sm font-medium text-gray-700">Check-out
                    <input type="date" name="check_out" value="{{ old('check_out', $reservation->check_out?->format('Y-m-d')) }}" required class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#2B433E] focus:outline-none focus:ring-1 focus:ring-[#2B433E]">
                </label>
                <label class="text-sm font-medium text-gray-700">Status
                    <select name="status" required class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-[#2B433E] focus:outline-none focus:ring-1 focus:ring-[#2B433E]">
                        @foreach (['pending' => 'Pending', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $reservation->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-sm font-medium text-gray-700 sm:col-span-2">Notes
                    <textarea name="notes" rows="4" maxlength="2000" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#2B433E] focus:outline-none focus:ring-1 focus:ring-[#2B433E]">{{ old('notes', $reservation->notes) }}</textarea>
                </label>
            </div>

            <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
                <a href="{{ route('admin.bookings.show', $reservation) }}" class="rounded-md border border-gray-300 px-5 py-2.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-50">Cancel</a>
                <button type="submit" class="rounded-md bg-[#2B433E] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#213531]">Save changes</button>
            </div>
        </form>
    </main>
</body>
</html>
