
@extends('layouts.app')
@section('title', 'Titan | Multipurpose HTML5 Template')

@section('content')

    <div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(56,189,248,0.2),_transparent_32%),linear-gradient(135deg,_#020617,_#111827)]">

        <main class="mx-auto max-w-7xl px-6 pb-20 pt-6 lg:px-8 lg:pt-10">
            <section class="grid items-center gap-10 rounded-[2rem] border border-slate-800 bg-slate-900/70 p-8 shadow-2xl shadow-slate-950/40 backdrop-blur lg:grid-cols-[1.05fr_0.95fr] lg:p-12">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.35em] text-sky-300">Powerful. Multipurpose. 100+ layouts</p>
                    <h1 class="mt-5 text-4xl font-semibold leading-tight text-white sm:text-5xl lg:text-6xl">
                        Start creating beautiful websites with Titan.
                    </h1>
                    <p class="mt-6 text-lg leading-8 text-slate-300">
                        The original Titan experience is all about polished visuals, flexible layouts, and a premium marketing presence. This version keeps that spirit while using Tailwind for a cleaner, more modern presentation.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="/login" class="rounded-full bg-sky-500 px-6 py-3 text-sm font-semibold text-white transition hover:bg-sky-400">
                            Download free
                        </a>
                        <a href="#features" class="rounded-full border border-slate-700 px-6 py-3 text-sm font-semibold text-slate-200 transition hover:border-slate-500 hover:bg-slate-800/70">
                            View demos
                        </a>
                    </div>
                </div>

                <div class="rounded-[1.5rem] border border-slate-800 bg-slate-950/80 p-6">
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Featured demo</p>
                    <h2 class="mt-3 text-2xl font-semibold text-white">Fullscreen video background</h2>
                    <p class="mt-3 text-sm leading-7 text-slate-400">
                        A bold, cinematic hero section with a premium feel, built to feel like the original Titan landing page.
                    </p>
                    <div class="mt-6 grid gap-3 sm:grid-cols-2">
                        <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-4">
                            <p class="text-sm text-slate-400">Layout</p>
                            <p class="mt-2 font-semibold text-white">Responsive & modern</p>
                        </div>
                        <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-4">
                            <p class="text-sm text-slate-400">Style</p>
                            <p class="mt-2 font-semibold text-white">Elegant & polished</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="features" class="mt-10 grid gap-6 md:grid-cols-3">
                <article class="rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
                    <h3 class="text-lg font-semibold text-white">Flexible pages</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-400">A range of layouts and sections that feel at home in a modern marketing site.</p>
                </article>
                <article class="rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
                    <h3 class="text-lg font-semibold text-white">Premium presentation</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-400">Strong typography, thoughtful spacing, and clean CTAs help tell the story instantly.</p>
                </article>
                <article class="rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
                    <h3 class="text-lg font-semibold text-white">Tailwind styling</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-400">The same visual ambition, now built with utility classes that are easy to adapt.</p>
                </article>
            </section>
        </main>
    </div>

    @endsection

