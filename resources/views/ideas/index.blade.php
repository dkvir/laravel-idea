<x-layout>
    <section class="mx-auto max-w-3xl space-y-8" aria-labelledby="ideas-title">
        <header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 id="ideas-title" class="text-2xl font-bold">Ideas</h1>
                    <p class="mt-2 text-sm text-muted-foreground">Keep track of the ideas you want to work on.</p>
                </div>
                <a href="#" class="inline-flex items-center rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground transition hover:bg-primary/85">
                    Create idea
                </a>
            </div>
        </header>

        @forelse ($ideas as $idea)
            <a href="{{ route('ideas.show', $idea) }}" class="block rounded-xl border border-border bg-card p-6 text-foreground no-underline transition-colors hover:border-primary/40 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="font-semibold">{{ $idea->title }}</h2>
                    <x-idea.status :status="$idea->status->value">
                        {{ $idea->status->label() }}
                    </x-idea.status>
                </div>

                @if ($idea->description)
                    <p class="mt-3 text-sm leading-6 text-muted-foreground">{{ $idea->description }}</p>
                @endif

                <p class="mt-5 text-xs text-muted-foreground">Added {{ $idea->created_at->format('M j, Y') }}</p>
            </a>
        @empty
            <p class="rounded-xl border border-border bg-card p-6 text-sm text-muted-foreground">
                You don’t have any ideas yet.
            </p>
        @endforelse
    </section>
</x-layout>
