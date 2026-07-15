<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
    <div class="flex min-h-screen">
        <aside class="flex w-72 flex-col justify-between border-r border-slate-200 bg-slate-950 px-6 py-8 text-slate-100">
            <div>
                <div class="text-sm font-semibold uppercase tracking-[0.35em] text-sky-400">Titan</div>
                <p class="mt-2 text-sm text-slate-400">Admin workspace</p>
                <nav class="mt-8 space-y-2">
                    <a href="/dashboard" class="flex items-center rounded-2xl bg-slate-800/80 px-4 py-3 text-sm font-medium text-white">Overview</a>
                    <a href="/project" class="flex items-center rounded-2xl px-4 py-3 text-sm text-slate-300 transition hover:bg-slate-800/60 hover:text-white">Projects</a>
                    <a href="#" class="flex items-center rounded-2xl px-4 py-3 text-sm text-slate-300 transition hover:bg-slate-800/60 hover:text-white">Analytics</a>
                    <a href="#" class="flex items-center rounded-2xl px-4 py-3 text-sm text-slate-300 transition hover:bg-slate-800/60 hover:text-white">Messages</a>
                    <a href="#" class="flex items-center rounded-2xl px-4 py-3 text-sm text-slate-300 transition hover:bg-slate-800/60 hover:text-white">Settings</a>
                </nav>
            </div>
            <a href="/" class="rounded-2xl border border-slate-800 px-4 py-3 text-center text-sm text-slate-300 transition hover:border-sky-400 hover:text-white">Back to home</a>
        </aside>

        <main class="flex-1 bg-slate-50 p-6 lg:p-8">
            <header class="mb-6 flex items-center justify-between rounded-3xl border border-slate-200 bg-white px-6 py-4 shadow-sm">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-600">Dashboard</p>
                    <h1 class="text-xl font-semibold text-slate-900">@yield('page-title', 'Welcome back')</h1>
                </div>
                <a href="/" class="rounded-full border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">Sign out</a>
            </header>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
