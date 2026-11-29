<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avelune - Available Room</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen bg-[#F3F4F6] pb-12 font-inter text-gray-800 antialiased">
    @include('components.navbaradmin')

    <main class="mx-auto max-w-[1400px] px-8 pt-8">
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Available Room</h1>
                <p class="mt-1 text-xs font-normal text-gray-500">Manage all hotel rooms</p>
            </div>
                <a href="{{ route('admin.rooms.create') }}"
                    class="flex items-center gap-2 rounded-md bg-[#2B433E] px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition-all hover:bg-[#213531] active:scale-95">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>New room</span>
                </a>
        </div>

        <div class="overflow-hidden rounded-lg border border-gray-200/80 bg-white shadow-sm">
                @if (session('success'))
                    <p class="border-b border-green-100 bg-green-50 px-6 py-3 text-sm text-green-800">{{ session('success') }}</p>
                @endif

            <div class="overflow-x-auto">
                <table class="w-full border-collapse whitespace-nowrap text-left">
                    <thead>
                        <tr class="border-b border-gray-200 bg-gray-50 text-[11px] font-bold uppercase tracking-wider text-gray-600">
                            <th scope="col" class="px-6 py-3.5">NO.</th>
                            <th scope="col" class="px-4 py-3.5">ROOM NUMBER</th>
                            <th scope="col" class="px-4 py-3.5">ROOM SUITE</th>
                            <th scope="col" class="px-4 py-3.5">GUEST CAPACITY</th>
                            <th scope="col" class="px-4 py-3.5">STATUS</th>
                            <th scope="col" class="px-6 py-3.5 text-center">ACTION</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-xs font-normal text-gray-600">
                        @forelse ($rooms as $index => $room)
                            <tr class="transition-colors hover:bg-gray-50/80">
                                <td class="px-6 py-4 font-medium text-gray-500">{{ $rooms->firstItem() + $index }}</td>
                                <td class="px-4 py-4 font-semibold text-gray-900">{{ $room->room_number }}</td>
                                <td class="px-4 py-4 font-medium text-gray-800">{{ $room->suite_name }}</td>
                                <td class="px-4 py-4 text-gray-700">{{ $room->guest_capacity }} people</td>
                                <td class="px-4 py-4">
                                    <span @class([
                                        'inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-semibold',
                                        'bg-emerald-100 text-emerald-700' => $room->status === 'available',
                                        'bg-amber-100 text-amber-700' => $room->status === 'occupied',
                                        'bg-rose-100 text-rose-700' => $room->status === 'maintenance',
                                    ])>{{ ucfirst($room->status) }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-3">
                                        <a href="{{ route('admin.rooms.show', $room) }}" class="p-1 text-gray-400 transition hover:text-blue-600" title="View room" aria-label="View room details">
                                            <i class="fa-regular fa-eye text-sm"></i>
                                        </a>
                                        <a href="{{ route('admin.rooms.edit', $room) }}" class="p-1 text-gray-400 transition hover:text-amber-600" title="Edit room" aria-label="Edit room">
                                            <i class="fa-regular fa-pen-to-square text-sm"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" onsubmit="return confirm('Permanently delete this room? This action cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1 text-gray-400 transition hover:text-rose-600" title="Delete room" aria-label="Delete room">
                                                <i class="fa-regular fa-trash-can text-sm"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">No rooms found. Create a room to get started.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-100 p-4">
                {{ $rooms->links() }}
            </div>
        </div>
    </main>
</body>

</html>
