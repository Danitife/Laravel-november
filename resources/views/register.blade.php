<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Titan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full items-center justify-center bg-[radial-gradient(circle_at_top_left,_rgba(56,189,248,0.18),_transparent_30%),linear-gradient(135deg,_#020617,_#111827)] px-4 py-12 text-slate-100">
    <div class="w-full max-w-5xl overflow-hidden rounded-[2rem] border border-slate-800 bg-slate-900/80 shadow-2xl shadow-slate-950/40 backdrop-blur lg:grid lg:grid-cols-[0.95fr_1.05fr]">
        <div class="bg-gradient-to-br from-sky-600 to-slate-900 p-8 sm:p-10">
            <p class="text-sm font-semibold uppercase tracking-[0.35em] text-sky-100">Titan</p>
            <h1 class="mt-4 text-3xl font-semibold text-white">Welcome back</h1>
            <p class="mt-4 text-sm leading-7 text-sky-100">
                Sign in to continue your experience with a clean, polished interface that feels aligned with the Titan demo style.
            </p>
        </div>

        <div class="p-8 sm:p-10">
            <h2 class="text-2xl font-semibold text-white">Sign up</h2>
            <p class="mt-2 text-sm text-slate-400">Create an account to get started.</p>

            <form method="POST" action="/register" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="first_name" class="mb-2 block text-sm font-medium text-slate-300">First Name</label>
                    <input name="first_name" type="text" placeholder="John" class="w-full rounded-2xl border border-slate-700 bg-slate-950/70 px-4 py-3 text-sm text-white outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20">
                </div>
                <div>
                    <label for="last_name" class="mb-2 block text-sm font-medium text-slate-300">Last Name</label>
                    <input name="last_name" type="text" placeholder="Doe" class="w-full rounded-2xl border border-slate-700 bg-slate-950/70 px-4 py-3 text-sm text-white outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20">
                </div>
                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-slate-300">Email</label>
                    <input name="email" type="email" placeholder="you@example.com" class="w-full rounded-2xl border border-slate-700 bg-slate-950/70 px-4 py-3 text-sm text-white outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20">
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-medium text-slate-300">Password</label>
                    <input name="password" type="password" placeholder="Enter your password" class="w-full rounded-2xl border border-slate-700 bg-slate-950/70 px-4 py-3 text-sm text-white outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20">
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 text-slate-400">
                        <input type="checkbox" class="h-4 w-4 rounded border-slate-700 bg-slate-950 text-sky-600 focus:ring-sky-500">
                        Remember me
                    </label>
                    <a href="#" class="font-medium text-sky-300 transition hover:text-sky-200">Forgot password?</a>
                </div>

                <button type="submit" class="w-full rounded-2xl bg-sky-500 px-4 py-3 text-sm font-semibold text-white transition hover:bg-sky-400">
                    Sign up
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-400">
                Need an account?
                <a href="/" class="font-medium text-sky-300 transition hover:text-sky-200">Go back home</a>
            </p>
        </div>
    </div>
</body>
</html>
