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

                    <form action="{{ route('idea.destroy', $idea) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="inline-flex items-center rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-500">
                            Delete
                        </button>
                    </form>
                </div>
            </header>

            @if ($idea->image_path)
                <figure class="mt-6 overflow-hidden rounded-lg border border-border bg-background">
                    <img src="{{ asset('storage/' . $idea->image_path) }}" alt="{{ $idea->title }}"
                        class="max-h-[32rem] w-full object-cover">
                </figure>
            @endif

            @if ($idea->description)
                <div class="py-6 text-sm leading-7 text-muted-foreground">
                    {{ $idea->description }}
                </div>
            @endif

            <p class="border-t border-border pt-5 text-xs text-muted-foreground">
                Added {{ $idea->created_at->format('M j, Y') }}
            </p>
        </section>
        @if ($idea->steps->isNotEmpty())
            <section class="rounded-xl border border-border bg-card p-6 sm:p-8" aria-labelledby="idea-steps-title">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 id="idea-steps-title" class="text-lg font-semibold">Steps</h2>
                        <p class="mt-1 text-sm text-muted-foreground">The steps planned for this idea.</p>
                    </div>
                    <span
                        class="rounded-full border border-border px-2.5 py-1 text-xs font-medium text-muted-foreground">
                        {{ $idea->steps->count() }}
                        {{ \Illuminate\Support\Str::plural('step', $idea->steps->count()) }}
                    </span>
                </div>

                <ol class="mt-5 space-y-3">
                    @foreach ($idea->steps as $step)
                        <li>
                            <form action="{{ route('step.update', $step) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" aria-pressed="{{ $step->completed ? 'true' : 'false' }}"
                                    class="flex w-full items-center gap-3 rounded-lg border border-border bg-background/50 p-4 text-left transition-colors hover:border-primary/40 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                    <span aria-hidden="true"
                                        class="flex size-5 shrink-0 items-center justify-center rounded-full border {{ $step->completed ? 'border-primary bg-primary text-primary-foreground' : 'border-border text-transparent' }}">
                                        <svg viewBox="0 0 16 16" fill="none" aria-hidden="true" class="size-3">
                                            <path d="m3 8 3 3 7-7" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                    <span
                                        class="text-sm {{ $step->completed ? 'text-muted-foreground line-through' : 'text-foreground' }}">
                                        {{ $step->description }}
                                    </span>
                                </button>
                            </form>
                        </li>
                    @endforeach
                </ol>
            </section>
        @endif
        @if (count($idea->links ?? []))
            <x-idea.links :idea="$idea" />
        @endif
    </article>
</x-layout>
