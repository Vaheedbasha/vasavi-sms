@extends('layouts.guest')

@section('title', 'Sign in')

@section('content')
    @if ($errors->any())
        <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                   autocomplete="username"
                   class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-[#0f2742] focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-500">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
            <input id="password" name="password" type="password" required
                   autocomplete="current-password"
                   class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-[#0f2742] focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-500">
        </div>

        <button type="submit"
                class="w-full rounded-md bg-[#0f2742] px-4 py-2 text-sm font-semibold text-white hover:bg-[#16375c] focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-500">
            Sign in
        </button>
    </form>

    <p class="mt-4 text-xs text-slate-500">
        Accounts are issued by the Stores Admin. There is no self-registration.
    </p>
@endsection
