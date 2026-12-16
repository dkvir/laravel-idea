@props(['idea'])

@php($links = $idea->links ?? [])
@php($linkCount = count($links))

<section class="rounded-xl border border-border bg-card p-6 sm:p-8" aria-labelledby="related-links-title">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 id="related-links-title" class="text-lg font-semibold">Related links</h2>
            <p class="mt-1 text-sm text-muted-foreground">Useful pages connected to this idea.</p>
        </div>
        <span class="rounded-full border border-border px-2.5 py-1 text-xs font-medium text-muted-foreground">
            {{ $linkCount }} {{ \Illuminate\Support\Str::plural('link', $linkCount) }}
        </span>
    </div>

    <ul class="mt-5 space-y-3">
        @forelse ($links as $link)
            <li class="rounded-lg border border-border bg-background/50 p-4 transition-colors hover:border-primary/40">
                <a href="{{ $link }}" target="_blank" rel="noopener noreferrer"
                    class="break-all text-sm font-medium text-primary underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary">
                    {{ $link }}
                </a>
            </li>
        @empty
            <li
                class="rounded-lg border border-dashed border-border px-4 py-6 text-center text-sm text-muted-foreground">
                No related links yet.
            </li>
        @endforelse
    </ul>
</section>
