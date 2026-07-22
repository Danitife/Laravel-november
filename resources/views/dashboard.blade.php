@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('page-title', 'Overview')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
        <div class="space-y-6">
            <section class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-500">Overview</p>
                        <h2 class="mt-2 text-2xl font-semibold text-slate-900">Welcome back, 
                            @if($role === 'Admin')
                                Admin
                            @else
                                {{ $username }}
                            @endif
                        </h2>
                    </div>
                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-sm font-medium text-emerald-700">Online</span>
                </div>
                <p class="mt-4 text-sm leading-7 text-slate-600">Here is a quick summary of your recent activity and progress across the workspace.</p>
            </section>

            <section class="grid gap-4 md:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-500">Projects</p>
                    <h3 class="mt-3 text-xl font-semibold text-slate-900">4 active projects</h3>
                    <p class="mt-2 text-sm text-slate-600">A healthy mix of planning, execution, and review tasks.</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-500">Tasks</p>
                    <h3 class="mt-3 text-xl font-semibold text-slate-900">12 pending</h3>
                    <p class="mt-2 text-sm text-slate-600">A few items still need follow-up before the next milestone.</p>
                </div>
            </section>
        </div>

        <aside class="space-y-6">
            <section class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-500">Activity</p>
                <ul class="mt-4 space-y-3 text-sm text-slate-600">
                    <li>• New client feedback received</li>
                    <li>• Design review scheduled for tomorrow</li>
                    <li>• Team update shared successfully</li>
                </ul>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-500">Quick notes</p>
                <p class="mt-3 text-sm leading-7 text-slate-600">This is placeholder content to show how the right-hand area can hold supporting details and summaries.</p>
            </section>
        </aside>
        
    </div>
    <div class="w-50 bg-red-500 h-[50px]">
        <h1>All Users</h1>
        <ul>
            @foreach ($users as $user)
                <li>{{ $user['name'] }} - {{ $user['email'] }}</li>
            @endforeach
        </ul>
    </div>
@endsection
