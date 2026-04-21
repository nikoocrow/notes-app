@extends('layouts.guest')

@section('title', 'Reset Password — NotesApp')

@section('content')
    <div class="mb-7">
        <div class="w-11 h-11 bg-primary-soft rounded-xl flex items-center justify-center mb-4">
            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>
        <h1 class="font-heading text-2xl font-bold text-ink mb-1">Forgot password?</h1>
        <p class="text-sm text-muted">Enter your email and we'll send you a reset link.</p>
    </div>

    @if (session('status'))
        <div class="mb-4 text-sm text-green-600 bg-green-50 border border-green-200 rounded-lg px-4 py-3">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-ink-secondary mb-1.5">Email address</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                autocomplete="email"
                required
                class="w-full px-3.5 py-2.5 rounded-lg border @error('email') border-red-400 @else border-divider @enderror bg-cream focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 text-ink text-sm transition-shadow"
                placeholder="you@example.com"
            >
            @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>

        <button
            type="submit"
            class="w-full bg-primary hover:bg-primary-hover active:scale-[0.99] text-white font-semibold py-2.5 rounded-lg transition-all text-sm"
        >
            Send Reset Link
        </button>
    </form>

    <p class="text-center text-sm text-muted mt-6">
        <a href="{{ route('login') }}" class="text-primary font-medium hover:underline">← Back to sign in</a>
    </p>
@endsection
