<x-layout>
    <section class="mx-auto max-w-3xl space-y-8" aria-labelledby="ideas-title">
        <header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 id="ideas-title" class="text-2xl font-bold">Ideas</h1>
                    <p class="mt-2 text-sm text-muted-foreground">Keep track of the ideas you want to work on.</p>
                </div>
                <a href="#"
                    class="inline-flex items-center rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground transition hover:bg-primary/85">
                    Create idea
                </a>
            </div>
        </header>

        <div class="filter-list" aria-label="Filter ideas by status">
            <a href="/ideas"
                class="filter-link {{ request('status') ? 'filter-link-inactive' : 'filter-link-active' }}">
                <span class="span">All</span>
                <span class="span">({{ $statusCounts->get('all', 0) }})</span>
            </a>
            @foreach (App\IdeaStatus::cases() as $status)
                <a href="/ideas?status={{ $status->value }}"
                    class="filter-link {{ request('status') === $status->value ? 'filter-link-active' : 'filter-link-inactive' }}">
                    <span class="span">{{ $status->label() }}</span>
                    <span class="span">({{ $statusCounts->get($status->value, 0) }})</span>
                </a>
            @endforeach
        </div>

        @forelse ($ideas as $idea)
            <a href="{{ route('ideas.show', $idea) }}"
                class="block rounded-xl border border-border bg-card p-6 text-foreground no-underline transition-colors hover:border-primary/40 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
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
