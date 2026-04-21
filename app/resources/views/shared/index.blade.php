@extends('layouts.app')

@section('title', 'Shared With Me — NotesApp')

@section('content')
    <div class="mb-8">
        <h1 class="font-heading text-2xl font-bold text-ink">Shared with me</h1>
        <p class="text-sm text-muted mt-0.5">2 notes shared with you</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

        {{-- Shared note card 1 (edit permission) --}}
        <div class="bg-surface rounded-xl border border-divider p-5 hover:shadow-md transition-shadow group cursor-pointer">
            <div class="flex items-start justify-between gap-2 mb-3">
                <a href="{{ route('notes.show', 4) }}" class="flex-1">
                    <h3 class="font-heading font-semibold text-ink text-base leading-snug hover:text-primary transition-colors">
                        Team Sprint Retrospective
                    </h3>
                </a>
                <a href="{{ route('notes.edit', 4) }}"
                   class="p-1.5 rounded-lg hover:bg-primary-soft text-muted hover:text-primary transition-colors opacity-0 group-hover:opacity-100 flex-shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                </a>
            </div>
            <a href="{{ route('notes.show', 4) }}">
                <p class="text-sm text-muted leading-relaxed line-clamp-3 mb-4">
                    Sprint 12 retrospective notes. What went well: fast deploys, clear tickets.
                    What to improve: better async communication during blockers.
                </p>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <div class="w-5 h-5 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-[10px] font-semibold text-green-600">A</span>
                        </div>
                        <span class="text-xs text-muted">Ana García</span>
                    </div>
                    <span class="text-xs px-2 py-0.5 bg-success-soft text-success rounded-full font-medium">Can edit</span>
                </div>
            </a>
        </div>

        {{-- Shared note card 2 (read permission) --}}
        <div class="bg-surface rounded-xl border border-divider p-5 hover:shadow-md transition-shadow cursor-pointer">
            <div class="mb-3">
                <a href="{{ route('notes.show', 5) }}">
                    <h3 class="font-heading font-semibold text-ink text-base leading-snug hover:text-primary transition-colors">
                        Product Vision 2026
                    </h3>
                </a>
            </div>
            <a href="{{ route('notes.show', 5) }}">
                <p class="text-sm text-muted leading-relaxed line-clamp-3 mb-4">
                    High-level strategy document outlining the product direction for 2026. Focus areas:
                    collaboration, mobile experience, and integrations ecosystem.
                </p>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <div class="w-5 h-5 rounded-full bg-orange-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-[10px] font-semibold text-orange-600">M</span>
                        </div>
                        <span class="text-xs text-muted">Mateo López</span>
                    </div>
                    <span class="text-xs px-2 py-0.5 bg-cream text-muted rounded-full border border-divider">Can view</span>
                </div>
            </a>
        </div>

    </div>

    {{-- Empty state (for reference) --}}
    {{--
    <div class="text-center py-20">
        <div class="w-16 h-16 bg-primary-soft rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
        <h3 class="font-heading font-semibold text-ink text-lg mb-1">Nothing shared yet</h3>
        <p class="text-sm text-muted">Notes shared with you will appear here.</p>
    </div>
    --}}
@endsection
