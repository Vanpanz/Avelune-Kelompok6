<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Details</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen bg-[#F3F4F6] pb-12 font-inter text-gray-800 antialiased">
    @include('components.navbaradmin')

    <main class="mx-auto max-w-[1000px] px-4 pt-8 sm:px-8">
        <div class="mb-8 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Room Details</h1>
                <p class="mt-1 text-xs text-gray-500">View room information</p>
            </div>
            <a href="{{ route('admin.rooms.edit', $room) }}" class="rounded-md bg-[#2B433E] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#213531]">Edit room</a>
        </div>

        <section class="overflow-hidden rounded-lg border border-gray-200/80 bg-white shadow-sm">
            <dl class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">
                <div><dt class="text-xs font-semibold uppercase text-gray-500">Room number</dt><dd class="mt-1 text-sm text-gray-900">{{ $room->room_number }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase text-gray-500">Suite name</dt><dd class="mt-1 text-sm text-gray-900">{{ $room->suite_name }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase text-gray-500">Guest capacity</dt><dd class="mt-1 text-sm text-gray-900">{{ $room->guest_capacity }} people</dd></div>
                <div><dt class="text-xs font-semibold uppercase text-gray-500">Status</dt><dd class="mt-1 text-sm capitalize text-gray-900">{{ $room->status }}</dd></div>
            </dl>
            <div class="border-t border-gray-100 p-4">
                <a href="{{ route('admin.available-room') }}" class="text-sm font-medium text-[#2B433E] hover:underline">Back to available rooms</a>
            </div>
        </section>
    </main>
</body>
</html>
