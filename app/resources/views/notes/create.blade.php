@extends('layouts.app')

@section('title', 'New Note — NotesApp')

@section('content')
    <div class="max-w-2xl">
        {{-- Header --}}
        <div class="flex items-center gap-3 mb-8">
            <a href="{{ route('notes.index') }}"
               class="p-1.5 rounded-lg hover:bg-divider text-muted hover:text-ink transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="font-heading text-2xl font-bold text-ink">New Note</h1>
        </div>

        <form method="POST" action="#" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-ink-secondary mb-1.5">Title</label>
                <input
                    type="text"
                    name="title"
                    required
                    autofocus
                    class="w-full px-4 py-3 rounded-xl border border-divider bg-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 text-ink font-heading font-semibold text-lg transition-shadow"
                    placeholder="Note title..."
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-ink-secondary mb-1.5">Content</label>
                <textarea
                    name="content"
                    rows="12"
                    required
                    class="w-full px-4 py-3 rounded-xl border border-divider bg-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 text-ink text-sm leading-relaxed transition-shadow resize-none"
                    placeholder="Write your note here..."
                ></textarea>
            </div>

            <div class="flex items-center gap-3 py-1">
                <button
                    type="button"
                    x-data="{ on: false }"
                    @click="on = !on"
                    :class="on ? 'bg-primary' : 'bg-divider'"
                    class="relative inline-flex h-5 w-9 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-primary/30"
                    role="switch"
                    id="is-public-toggle"
                >
                    <span
                        :class="on ? 'translate-x-4' : 'translate-x-0'"
                        class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow transition duration-200"
                    ></span>
                </button>
                <label for="is-public-toggle" class="text-sm font-medium text-ink-secondary cursor-pointer">
                    Make publicly accessible via link
                </label>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button
                    type="submit"
                    class="bg-primary hover:bg-primary-hover text-white font-semibold px-6 py-2.5 rounded-lg transition-colors text-sm"
                >
                    Save Note
                </button>
                <a href="{{ route('notes.index') }}"
                   class="text-sm font-medium text-muted hover:text-ink transition-colors px-2 py-2.5">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
