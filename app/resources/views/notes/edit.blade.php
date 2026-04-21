@extends('layouts.app')

@section('title', 'Edit Note — NotesApp')

@section('content')
    <div class="max-w-2xl">
        {{-- Header --}}
        <div class="flex items-center gap-3 mb-8">
            <a href="{{ route('notes.show', 1) }}"
               class="p-1.5 rounded-lg hover:bg-divider text-muted hover:text-ink transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="font-heading text-2xl font-bold text-ink">Edit Note</h1>
        </div>

        <form method="POST" action="#" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-ink-secondary mb-1.5">Title</label>
                <input
                    type="text"
                    name="title"
                    value="Q2 Roadmap Planning"
                    required
                    class="w-full px-4 py-3 rounded-xl border border-divider bg-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 text-ink font-heading font-semibold text-lg transition-shadow"
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-ink-secondary mb-1.5">Content</label>
                <textarea
                    name="content"
                    rows="12"
                    required
                    class="w-full px-4 py-3 rounded-xl border border-divider bg-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 text-ink text-sm leading-relaxed transition-shadow resize-none"
                >Discussed the main priorities for Q2 with the product team. Key items on the agenda were the authentication improvements, the note sharing feature, and overall performance optimisations across the board.

Authentication: Migrate to a more robust session management strategy. Introduce remember-me tokens with a 30-day expiry and add 2FA as an optional feature.

Sharing: The note-sharing module needs to support granular permissions — read vs edit — and allow owners to revoke access at any time.

Performance: Lazy-load note content on the index page and investigate full-text search with MySQL. Aim for &lt;200ms average response time.</textarea>
            </div>

            <div class="flex items-center gap-3 py-1"
                 x-data="{ on: true }">
                <button
                    type="button"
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

            <div class="flex items-center justify-between pt-2 border-t border-divider">
                <div class="flex items-center gap-3">
                    <button
                        type="submit"
                        class="bg-primary hover:bg-primary-hover text-white font-semibold px-6 py-2.5 rounded-lg transition-colors text-sm"
                    >
                        Save Changes
                    </button>
                    <a href="{{ route('notes.show', 1) }}"
                       class="text-sm font-medium text-muted hover:text-ink transition-colors px-2 py-2.5">
                        Cancel
                    </a>
                </div>

                <form method="POST" action="#"
                      x-data
                      @submit.prevent="confirm('Delete this note permanently?') && $el.submit()">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 text-sm text-muted hover:text-danger transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Delete note
                    </button>
                </form>
            </div>
        </form>
    </div>
@endsection
