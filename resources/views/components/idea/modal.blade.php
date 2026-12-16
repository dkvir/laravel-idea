@props(['name', 'title'])

<dialog id="{{ $name }}" class="modal" aria-labelledby="modal-{{ $name }}-title"
    onclick="if (event.target === this) this.close()">
    <section class="modal-panel">
        <header class="modal-header">
            <h2 id="modal-{{ $name }}-title" class="title">{{ $title }}</h2>
            <form method="dialog">
                <button type="submit" class="modal-close" aria-label="Close dialog">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                </svg>
                </button>
            </form>
        </header>
        <div class="modal-content">
            {{ $slot }}
        </div>
    </section>
</dialog>
