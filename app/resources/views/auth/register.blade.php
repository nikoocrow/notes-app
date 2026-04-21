@extends('layouts.guest')

@section('title', 'Create Account — NotesApp')

@section('content')
    <h1 class="font-heading text-2xl font-bold text-ink mb-1">Create account</h1>
    <p class="text-sm text-muted mb-7">Start organising your notes today</p>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-ink-secondary mb-1.5">Full name</label>
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                autocomplete="name"
                required
                class="w-full px-3.5 py-2.5 rounded-lg border @error('name') border-red-400 @else border-divider @enderror bg-cream focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 text-ink text-sm transition-shadow"
                placeholder="Nicolas Castro"
            >
            @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>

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
            <label class="block text-sm font-medium text-ink-secondary mb-1.5">Password</label>
            <input
                type="password"
                name="password"
                autocomplete="new-password"
                required
                class="w-full px-3.5 py-2.5 rounded-lg border @error('password') border-red-400 @else border-divider @enderror bg-cream focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 text-ink text-sm transition-shadow"
                placeholder="Min. 8 characters"
            >
            @error('password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-ink-secondary mb-1.5">Confirm password</label>
            <input
                type="password"
                name="password_confirmation"
                autocomplete="new-password"
                required
                class="w-full px-3.5 py-2.5 rounded-lg border border-divider bg-cream focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 text-ink text-sm transition-shadow"
                placeholder="••••••••"
            >
        </div>

        <button
            type="submit"
            class="w-full bg-primary hover:bg-primary-hover active:scale-[0.99] text-white font-semibold py-2.5 rounded-lg transition-all text-sm mt-2"
        >
            Create Account
        </button>
    </form>

    <p class="text-center text-sm text-muted mt-6">
        Already have an account?
        <a href="{{ route('login') }}" class="text-primary font-medium hover:underline">Sign in</a>
    </p>
@endsection
