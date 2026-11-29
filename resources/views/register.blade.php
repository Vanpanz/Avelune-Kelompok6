<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avelune - Sign Up</title>

    @vite(['resources/css/app.css'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen bg-[#f5f3ed] font-montserrat text-[#294c44]">
    <main class="grid min-h-screen min-[900px]:grid-cols-[1.05fr_0.95fr]">
        <section class="relative isolate flex min-h-[410px] flex-col overflow-hidden bg-[#1c382b] px-7 py-8 text-white sm:px-10 min-[900px]:sticky min-[900px]:top-0 min-[900px]:h-screen lg:px-14 lg:py-12">
            <img
                src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1800&q=90"
                alt=""
                fetchpriority="high"
                class="absolute inset-0 -z-20 h-full w-full object-cover object-center"
            >
            <div class="absolute inset-0 -z-10 bg-gradient-to-br from-black/50 via-[#1c382b]/35 to-[#1c382b]/80"></div>

            <a href="{{ route('home') }}" aria-label="Avelune home" class="relative z-10 inline-flex w-fit flex-col text-white transition-opacity hover:opacity-80">
                <span class="font-playfair text-3xl font-semibold tracking-[0.2em]">AVELUNE</span>
                <span class="mt-1 text-[10px] font-medium tracking-[0.28em] text-white/75">A PRIVATE RETREAT</span>
            </a>

            <div class="relative z-10 my-auto max-w-xl py-10 lg:py-16">
                <p class="mb-4 text-xs font-semibold tracking-[0.24em] text-[#e2c99e]">MAKE YOURSELF AT HOME</p>
                <h1 class="font-playfair text-4xl font-medium leading-tight sm:text-5xl lg:text-6xl">
                    Your next escape<br>
                    <span class="italic text-[#e2c99e]">starts here.</span>
                </h1>
                <p class="mt-5 max-w-md text-sm leading-7 text-white/85 sm:text-base">
                    Create an account and keep your favorite stays, plans, and little moments all in one place.
                </p>

                <div class="mt-8 flex flex-wrap gap-3 text-xs text-white/90">
                    <span class="rounded-full border border-white/30 bg-white/10 px-4 py-2">A warmer welcome</span>
                    <span class="rounded-full border border-white/30 bg-white/10 px-4 py-2">Easy to plan</span>
                    <span class="rounded-full border border-white/30 bg-white/10 px-4 py-2">Made for you</span>
                </div>
            </div>

            <p class="relative z-10 hidden text-xs tracking-wide text-white/70 min-[900px]:block">Avelune — find your own pace.</p>
        </section>

        <section class="flex items-center justify-center px-5 py-10 sm:px-8 sm:py-14 lg:px-12">
            <div class="w-full max-w-[500px] rounded-3xl border border-[#e6e3da] bg-white p-7 shadow-[0_24px_70px_rgba(27,54,45,0.08)] sm:p-9">
                <div class="mb-7">
                    <p class="mb-2 text-xs font-semibold tracking-[0.2em] text-[#a7793f]">JOIN THE AVELUNE COMMUNITY</p>
                    <h2 class="font-playfair text-4xl font-medium text-[#294c44] sm:text-[42px]">Create your account</h2>
                    <p class="mt-2 text-sm leading-6 text-[#687870]">A more personal stay is just a few details away.</p>
                </div>

                <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="mb-2 block text-xs font-semibold tracking-[0.08em] text-[#344b42]">FULL NAME</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Your full name"
                            required
                            autocomplete="name"
                            class="h-12 w-full rounded-xl border border-[#d8ded8] bg-[#fbfcfa] px-4 text-sm text-[#294c44] outline-none transition placeholder:text-[#9aa59f] focus:border-[#52766a] focus:bg-white focus:ring-4 focus:ring-[#294c44]/10"
                        >
                        @error('name')
                            <span class="mt-2 block text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-xs font-semibold tracking-[0.08em] text-[#344b42]">EMAIL ADDRESS</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="you@example.com"
                            required
                            autocomplete="email"
                            class="h-12 w-full rounded-xl border border-[#d8ded8] bg-[#fbfcfa] px-4 text-sm text-[#294c44] outline-none transition placeholder:text-[#9aa59f] focus:border-[#52766a] focus:bg-white focus:ring-4 focus:ring-[#294c44]/10"
                        >
                        @error('email')
                            <span class="mt-2 block text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-xs font-semibold tracking-[0.08em] text-[#344b42]">PASSWORD</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Create a password"
                            required
                            autocomplete="new-password"
                            class="h-12 w-full rounded-xl border border-[#d8ded8] bg-[#fbfcfa] px-4 text-sm text-[#294c44] outline-none transition placeholder:text-[#9aa59f] focus:border-[#52766a] focus:bg-white focus:ring-4 focus:ring-[#294c44]/10"
                        >
                        @error('password')
                            <span class="mt-2 block text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-2 block text-xs font-semibold tracking-[0.08em] text-[#344b42]">CONFIRM PASSWORD</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Enter your password again"
                            required
                            autocomplete="new-password"
                            class="h-12 w-full rounded-xl border border-[#d8ded8] bg-[#fbfcfa] px-4 text-sm text-[#294c44] outline-none transition placeholder:text-[#9aa59f] focus:border-[#52766a] focus:bg-white focus:ring-4 focus:ring-[#294c44]/10"
                        >
                    </div>

                    <button type="submit" class="flex h-12 w-full items-center justify-center rounded-xl bg-[#294c44] text-sm font-semibold tracking-[0.08em] text-white transition hover:bg-[#1c382b] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#294c44]">
                        CREATE ACCOUNT
                    </button>
                </form>

                @error('google')
                    <p role="alert" class="mt-4 text-center text-sm text-red-600">{{ $message }}</p>
                @enderror

                <div class="my-5 flex items-center gap-4 text-xs text-[#87918b]">
                    <span class="h-px flex-1 bg-[#e3e7e2]"></span>
                    <span>or log in with</span>
                    <span class="h-px flex-1 bg-[#e3e7e2]"></span>
                </div>

                <a href="{{ route('google.redirect') }}" aria-label="Sign up with Google" class="flex h-12 w-full items-center justify-center gap-3 rounded-xl border border-[#d8ded8] bg-white text-sm font-medium text-[#344b42] transition hover:bg-[#f8faf8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#294c44]">
                    <svg aria-hidden="true" viewBox="0 0 48 48" class="h-5 w-5">
                        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5Z" transform="translate(0 4)"/>
                        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.73 7.18l7.62 5.91c4.45-4.11 7.15-10.16 7.15-17.56Z" transform="translate(0 4)"/>
                        <path fill="#FBBC05" d="M10.53 28.59a14.4 14.4 0 0 1 0-9.18l-7.98-6.19a23.9 23.9 0 0 0 0 21.56l7.98-6.19Z" transform="translate(0 4)"/>
                        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.9-5.8l-7.62-5.91c-2.12 1.42-4.83 2.27-8.28 2.27-6.26 0-11.57-4.22-13.46-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48Z" transform="translate(0 -4)"/>
                    </svg>
                    Continue with Google
                </a>

                <p class="mt-7 text-center text-sm text-[#687870]">
                    Already have an account?
                    <a href="{{ route('login') }}" class="ml-1 font-semibold text-[#a7793f] underline-offset-4 hover:underline">Log in</a>
                </p>
            </div>
        </section>
    </main>
</body>

</html>
