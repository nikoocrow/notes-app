@extends('layouts.app')

@section('title', 'Q2 Roadmap Planning — NotesApp')

@section('content')
    <div class="max-w-3xl" x-data="{ shareOpen: false }">

        {{-- Header --}}
        <div class="flex items-start justify-between gap-4 mb-8">
            <div class="flex items-center gap-3">
                <a href="{{ route('notes.index') }}"
                   class="p-1.5 rounded-lg hover:bg-divider text-muted hover:text-ink transition-colors flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="font-heading text-2xl font-bold text-ink">Q2 Roadmap Planning</h1>
                    <p class="text-xs text-muted mt-0.5">Apr 15, 2026 · last edited 2 hours ago</p>
                </div>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <button
                    @click="shareOpen = !shareOpen"
                    class="inline-flex items-center gap-2 border border-divider hover:border-primary hover:text-primary text-ink-secondary text-sm font-medium px-3.5 py-2 rounded-lg transition-colors"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Share
                </button>
                <a href="{{ route('notes.edit', 1) }}"
                   class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-white text-sm font-semibold px-3.5 py-2 rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                    Edit
                </a>
            </div>
        </div>

        {{-- Note content --}}
        <div class="bg-surface rounded-xl border border-divider p-7 mb-6">
            <div class="prose prose-sm max-w-none text-ink-secondary leading-relaxed">
                <p>
                    Discussed the main priorities for Q2 with the product team. Key items on the agenda were
                    the authentication improvements, the note sharing feature, and overall performance
                    optimisations across the board.
                </p>
                <p class="mt-4">
                    <strong class="text-ink">Authentication:</strong> Migrate to a more robust session management
                    strategy. Introduce remember-me tokens with a 30-day expiry and add 2FA as an optional feature.
                </p>
                <p class="mt-4">
                    <strong class="text-ink">Sharing:</strong> The note-sharing module needs to support
                    granular permissions — read vs edit — and allow owners to revoke access at any time.
                </p>
                <p class="mt-4">
                    <strong class="text-ink">Performance:</strong> Lazy-load note content on the index page
                    and investigate full-text search with MySQL. Aim for &lt;200ms average response time.
                </p>
            </div>
        </div>

        {{-- Sharing panel --}}
        <div x-show="shareOpen" x-transition class="bg-surface rounded-xl border border-divider p-6">
            <h2 class="font-heading font-semibold text-ink mb-5">Share this note</h2>

            {{-- Share form --}}
            <form method="POST" action="#" class="flex gap-2 mb-6">
                @csrf
                <input
                    type="email"
                    name="email"
                    placeholder="user@example.com"
                    class="flex-1 px-3.5 py-2 rounded-lg border border-divider bg-cream focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 text-ink text-sm transition-shadow"
                >
                <select
                    name="permission"
                    class="px-3 py-2 rounded-lg border border-divider bg-cream focus:outline-none focus:border-primary text-ink text-sm"
                >
                    <option value="read">Can view</option>
                    <option value="edit">Can edit</option>
                </select>
                <button
                    type="submit"
                    class="bg-primary hover:bg-primary-hover text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors whitespace-nowrap"
                >
                    Share
                </button>
            </form>

            {{-- People with access --}}
            <div>
                <p class="text-xs font-medium text-muted uppercase tracking-wide mb-3">People with access</p>
                <ul class="space-y-2.5">
                    <li class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                                <span class="text-xs font-semibold text-green-600">A</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-ink">Ana García</p>
                                <p class="text-xs text-muted">ana@example.com</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs px-2 py-0.5 bg-primary-soft text-primary rounded-full">Can edit</span>
                            <form method="POST" action="#">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1 rounded text-muted hover:text-danger hover:bg-danger-soft transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </li>
                    <li class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-full bg-orange-100 flex items-center justify-center flex-shrink-0">
                                <span class="text-xs font-semibold text-orange-600">M</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-ink">Mateo López</p>
                                <p class="text-xs text-muted">mateo@example.com</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs px-2 py-0.5 bg-cream text-muted rounded-full border border-divider">Can view</span>
                            <form method="POST" action="#">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1 rounded text-muted hover:text-danger hover:bg-danger-soft transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

    </div>
@endsection
