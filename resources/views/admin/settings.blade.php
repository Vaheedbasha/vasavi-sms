@extends('layouts.app')

@section('title', 'Application Settings')

@section('content')
    <div class="mb-5">
        <h1 class="text-lg font-semibold text-[#0f2742]">Application Settings</h1>
        <p class="text-sm text-slate-600">
            Read-only in Phase 1. Editing is added with the Administration screens; these values are the
            same ones the application uses at runtime.
        </p>
    </div>

    <div class="overflow-hidden rounded-lg border border-slate-200 bg-white">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th scope="col" class="px-4 py-2 text-left font-semibold text-slate-600">Setting</th>
                    <th scope="col" class="px-4 py-2 text-left font-semibold text-slate-600">Value</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <tr>
                    <td class="px-4 py-2 text-slate-600">Financial year start month</td>
                    <td class="px-4 py-2 font-medium text-slate-800">April ({{ $settings['financial_year_start_month'] }})</td>
                </tr>
                <tr>
                    <td class="px-4 py-2 text-slate-600">Date format</td>
                    <td class="px-4 py-2 font-medium text-slate-800">{{ $settings['date_format'] }} &middot; today is {{ $today }}</td>
                </tr>
                <tr>
                    <td class="px-4 py-2 text-slate-600">Timezone</td>
                    <td class="px-4 py-2 font-medium text-slate-800">{{ $settings['timezone'] }}</td>
                </tr>
                <tr>
                    <td class="px-4 py-2 text-slate-600">Reorder email recipients</td>
                    <td class="px-4 py-2 font-medium text-slate-800">
                        {{ $settings['reorder_recipients'] !== '' ? $settings['reorder_recipients'] : 'Not configured (decision U-13 pending)' }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
