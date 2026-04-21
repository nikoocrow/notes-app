@extends('layouts.guest')

@section('title', 'Sign In — NotesApp')

@section('content')
    <h1 class="font-heading text-2xl font-bold text-ink mb-1">Welcome back</h1>
    <p class="text-sm text-muted mb-7">Sign in to your NotesApp account</p>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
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

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label class="text-sm font-medium text-ink-secondary">Password</label>
                <a href="{{ route('password.request') }}" class="text-xs text-primary hover:underline">Forgot password?</a>
            </div>
            <input
                type="password"
                name="password"
                autocomplete="current-password"
                required
                class="w-full px-3.5 py-2.5 rounded-lg border border-divider bg-cream focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 text-ink text-sm transition-shadow"
                placeholder="••••••••"
            >
        </div>

        <div class="flex items-center gap-2 pt-1">
            <input type="checkbox" id="remember" name="remember" class="w-4 h-4 rounded border-divider accent-primary">
            <label for="remember" class="text-sm text-muted">Remember me</label>
        </div>

        <button
            type="submit"
            class="w-full bg-primary hover:bg-primary-hover active:scale-[0.99] text-white font-semibold py-2.5 rounded-lg transition-all text-sm mt-2"
        >
            Sign In
        </button>
    </form>

    <p class="text-center text-sm text-muted mt-6">
        Don't have an account?
        <a href="{{ route('register') }}" class="text-primary font-medium hover:underline">Create one</a>
    </p>
@endsection
