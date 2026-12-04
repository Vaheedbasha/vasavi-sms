@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-5">
        <h1 class="text-lg font-semibold text-[#0f2742]">Dashboard</h1>
        <p class="text-sm text-slate-600">Signed in as {{ $user->name }} ({{ $user->role->label() }}).</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-lg border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Role</p>
            <p class="mt-1 text-base font-semibold text-[#0f2742]">{{ $user->role->label() }}</p>
            <p class="mt-1 text-xs text-slate-500">Access is enforced server-side.</p>
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Today</p>
            <p class="mt-1 text-base font-semibold text-[#0f2742]">{{ $today }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $timezone }}</p>
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Financial year</p>
            <p class="mt-1 text-base font-semibold text-[#0f2742]">FY {{ $financialYear }}</p>
            <p class="mt-1 text-xs text-slate-500">1 April &ndash; 31 March.</p>
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Last sign-in</p>
            <p class="mt-1 text-base font-semibold text-[#0f2742]">{{ $lastLogin ?? 'This is your first sign-in' }}</p>
            <p class="mt-1 text-xs text-slate-500">Recorded on each successful login.</p>
        </div>
    </div>

    <div class="mt-6 rounded-lg border border-slate-200 bg-white p-5">
        <h2 class="text-sm font-semibold text-[#0f2742]">Phase 1 foundation</h2>
        <p class="mt-1 text-sm text-slate-600">
            Authentication, roles, application settings and the audit trail are active. Stock summaries,
            reorder alerts, approval queues and recent movements are added in later phases once those
            tables exist, so no figures are shown yet.
        </p>
        <ul class="mt-3 grid gap-1 text-sm text-slate-600 sm:grid-cols-2">
            <li>Masters and approvals &mdash; Phase 2</li>
            <li>Stock engine and opening stock &mdash; Phase 3</li>
            <li>Inward and outward &mdash; Phase 4</li>
            <li>Returns &mdash; Phase 5</li>
        </ul>
    </div>
@endsection
