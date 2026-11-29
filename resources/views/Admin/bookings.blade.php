<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin POV - List Booking</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen bg-[#F3F4F6] pb-12 font-inter text-gray-800 antialiased">
    @include('components.navbaradmin')

    <main class="mx-auto max-w-[1400px] px-4 pt-8 sm:px-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">List Booking</h1>
            <p class="mt-1 text-xs text-gray-500">Manage all hotel reservations seamlessly</p>
        </div>

        <section class="overflow-hidden rounded-lg border border-gray-200/80 bg-white shadow-sm">
            @if (session('success'))
                <p class="border-b border-green-100 bg-green-50 px-6 py-3 text-sm text-green-800">{{ session('success') }}</p>
            @endif

            <div class="overflow-x-auto">
                <table class="w-full border-collapse whitespace-nowrap text-left">
                    <thead>
                        <tr class="border-b border-gray-200 bg-gray-50 text-[11px] font-bold uppercase tracking-wider text-gray-600">
                            <th class="px-6 py-3.5">No.</th>
                            <th class="px-4 py-3.5">Booking ID</th>
                            <th class="px-4 py-3.5">Guest Name</th>
                            <th class="px-4 py-3.5">Room</th>
                            <th class="px-4 py-3.5">Booked At</th>
                            <th class="px-4 py-3.5">Check In</th>
                            <th class="px-4 py-3.5">Check Out</th>
                            <th class="px-4 py-3.5">Guests</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-xs font-normal text-gray-600">
                        @forelse ($reservations as $index => $reservation)
                            <tr class="transition-colors hover:bg-gray-50/80">
                                <td class="px-6 py-4 font-medium text-gray-500">{{ $reservations->firstItem() + $index }}</td>
                                <td class="px-4 py-4 font-semibold text-gray-900">AVL-{{ $reservation->created_at->format('ymd') }}-{{ str_pad((string) $reservation->id, 3, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-4 py-4 font-medium text-gray-800">{{ $reservation->guest_name }}</td>
                                <td class="px-4 py-4 text-gray-700">{{ $reservation->room_name }}</td>
                                <td class="px-4 py-4 text-gray-500">{{ $reservation->created_at->format('d M Y') }}</td>
                                <td class="px-4 py-4 text-gray-500">{{ $reservation->check_in?->format('d M Y') ?? '-' }}</td>
                                <td class="px-4 py-4 text-gray-500">{{ $reservation->check_out?->format('d M Y') ?? '-' }}</td>
                                <td class="px-4 py-4 text-gray-700">{{ $reservation->guest_count }}</td>
                                <td class="px-4 py-4">
                                    <span @class([
                                        'inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-semibold',
                                        'bg-emerald-100 text-emerald-700' => $reservation->status === 'confirmed',
                                        'bg-amber-100 text-amber-700' => $reservation->status === 'pending',
                                        'bg-gray-100 text-gray-700' => ! in_array($reservation->status, ['confirmed', 'pending'], true),
                                    ])>{{ ucfirst($reservation->status) }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-3">
                                        <a href="{{ route('admin.bookings.show', $reservation) }}" class="p-1 text-gray-400 transition hover:text-blue-600" title="View details" aria-label="View booking details">
                                            <i class="fa-regular fa-eye text-sm"></i>
                                        </a>
                                        <a href="{{ route('admin.bookings.edit', $reservation) }}" class="p-1 text-gray-400 transition hover:text-amber-600" title="Edit booking" aria-label="Edit booking">
                                            <i class="fa-regular fa-pen-to-square text-sm"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.bookings.destroy', $reservation) }}" onsubmit="return confirm('Permanently delete this booking? This action cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1 text-gray-400 transition hover:text-rose-600" title="Delete booking" aria-label="Delete booking">
                                                <i class="fa-regular fa-trash-can text-sm"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-6 py-10 text-center text-sm text-gray-500">No active bookings found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-100 p-4">
                {{ $reservations->links() }}
            </div>
        </section>
    </main>
</body>
</html>
