@extends('layouts.app')

@section('title', 'My Notes — NotesApp')

@section('content')
    {{-- Header --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="font-heading text-2xl font-bold text-ink">My Notes</h1>
            <p class="text-sm text-muted mt-0.5">3 notes</p>
        </div>
        <a href="{{ route('notes.create') }}"
           class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Note
        </a>
    </div>

    {{-- Notes grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

        {{-- Note card 1 --}}
        <div class="bg-surface rounded-xl border border-divider p-5 hover:shadow-md transition-shadow group cursor-pointer">
            <div class="flex items-start justify-between gap-2 mb-3">
                <a href="{{ route('notes.show', 1) }}" class="flex-1">
                    <h3 class="font-heading font-semibold text-ink text-base leading-snug hover:text-primary transition-colors">
                        Q2 Roadmap Planning
                    </h3>
                </a>
                <div class="flex gap-0.5 opacity-0 group-hover:opacity-100 transition-opacity flex-shrink-0">
                    <a href="{{ route('notes.edit', 1) }}"
                       class="p-1.5 rounded-lg hover:bg-primary-soft text-muted hover:text-primary transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                        </svg>
                    </a>
                    <button
                        x-data
                        @click="confirm('Delete this note?') && $el.closest('form').submit()"
                        class="p-1.5 rounded-lg hover:bg-danger-soft text-muted hover:text-danger transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </div>
            <a href="{{ route('notes.show', 1) }}">
                <p class="text-sm text-muted leading-relaxed line-clamp-3 mb-4">
                    Discussed the main priorities for Q2 including auth improvements, sharing features, and
                    performance optimisations across the board.
                </p>
                <div class="flex items-center justify-between">
                    <span class="text-xs text-muted">Apr 15, 2026</span>
                    <span class="text-xs px-2 py-0.5 bg-primary-soft text-primary rounded-full font-medium">Shared</span>
                </div>
            </a>
        </div>

        {{-- Note card 2 --}}
        <div class="bg-surface rounded-xl border border-divider p-5 hover:shadow-md transition-shadow group cursor-pointer">
            <div class="flex items-start justify-between gap-2 mb-3">
                <a href="{{ route('notes.show', 2) }}" class="flex-1">
                    <h3 class="font-heading font-semibold text-ink text-base leading-snug hover:text-primary transition-colors">
                        Book Recommendations
                    </h3>
                </a>
                <div class="flex gap-0.5 opacity-0 group-hover:opacity-100 transition-opacity flex-shrink-0">
                    <a href="{{ route('notes.edit', 2) }}"
                       class="p-1.5 rounded-lg hover:bg-primary-soft text-muted hover:text-primary transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                        </svg>
                    </a>
                    <button class="p-1.5 rounded-lg hover:bg-danger-soft text-muted hover:text-danger transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </div>
            <a href="{{ route('notes.show', 2) }}">
                <p class="text-sm text-muted leading-relaxed line-clamp-3 mb-4">
                    A curated list of books to read this year. Starting with Deep Work by Cal Newport and
                    then moving on to The Pragmatic Programmer.
                </p>
                <div class="flex items-center justify-between">
                    <span class="text-xs text-muted">Apr 10, 2026</span>
                </div>
            </a>
        </div>

        {{-- Note card 3 --}}
        <div class="bg-surface rounded-xl border border-divider p-5 hover:shadow-md transition-shadow group cursor-pointer">
            <div class="flex items-start justify-between gap-2 mb-3">
                <a href="{{ route('notes.show', 3) }}" class="flex-1">
                    <h3 class="font-heading font-semibold text-ink text-base leading-snug hover:text-primary transition-colors">
                        Recipe: Pasta al Limone
                    </h3>
                </a>
                <div class="flex gap-0.5 opacity-0 group-hover:opacity-100 transition-opacity flex-shrink-0">
                    <a href="{{ route('notes.edit', 3) }}"
                       class="p-1.5 rounded-lg hover:bg-primary-soft text-muted hover:text-primary transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                        </svg>
                    </a>
                    <button class="p-1.5 rounded-lg hover:bg-danger-soft text-muted hover:text-danger transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </div>
            <a href="{{ route('notes.show', 3) }}">
                <p class="text-sm text-muted leading-relaxed line-clamp-3 mb-4">
                    Ingredients: spaghetti, lemon zest, parmesan, butter, black pepper, pasta water.
                    Simple yet elegant weeknight dinner.
                </p>
                <div class="flex items-center justify-between">
                    <span class="text-xs text-muted">Apr 3, 2026</span>
                </div>
            </a>
        </div>

    </div>

    {{-- Empty state (hidden while there are notes — shown here for reference) --}}
    {{--
    <div class="text-center py-20">
        <div class="w-16 h-16 bg-primary-soft rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <h3 class="font-heading font-semibold text-ink text-lg mb-1">No notes yet</h3>
        <p class="text-sm text-muted mb-5">Create your first note to get started.</p>
        <a href="{{ route('notes.create') }}" class="inline-flex items-center gap-2 bg-primary text-white text-sm font-semibold px-4 py-2.5 rounded-lg hover:bg-primary-hover transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Note
        </a>
    </div>
    --}}
@endsection
