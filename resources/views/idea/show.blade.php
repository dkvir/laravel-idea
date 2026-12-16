<x-layout>
    <article class="mx-auto max-w-3xl space-y-8" aria-labelledby="idea-title">
        <a href="{{ route('ideas.index') }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-muted-foreground transition hover:text-foreground focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary">
            <span aria-hidden="true">←</span>
            Go back to ideas
        </a>

        <section class="rounded-xl border border-border bg-card p-6 sm:p-8">
            <header class="flex flex-wrap items-start justify-between gap-4 border-b border-border pb-6">
                <div class="space-y-3">
                    <x-idea.status :status="$idea->status->value">
                        {{ $idea->status->label() }}
                    </x-idea.status>
                    <h1 id="idea-title" class="text-2xl font-bold tracking-tight sm:text-3xl">
                        {{ $idea->title }}
                    </h1>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ url('/ideas/' . $idea->id . '/edit') }}"
                        class="inline-flex items-center rounded-lg border border-border px-4 py-2 text-sm font-semibold transition hover:bg-background focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                        Edit
                    </a>

                    <form action="{{ route('ideas.destroy', $idea) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="inline-flex items-center rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-500">
                            Delete
                        </button>
                    </form>
                </div>
            </header>

            @if ($idea->description)
                <div class="py-6 text-sm leading-7 text-muted-foreground">
                    {{ $idea->description }}
                </div>
            @endif

            <p class="border-t border-border pt-5 text-xs text-muted-foreground">
                Added {{ $idea->created_at->format('M j, Y') }}
            </p>
        </section>
        @if (count($idea->links ?? []))
            <x-idea.links :idea="$idea" />
        @endif
    </article>
</x-layout>
