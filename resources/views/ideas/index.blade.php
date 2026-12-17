<x-layout>
    <section class="mx-auto max-w-3xl space-y-8" aria-labelledby="ideas-title">
        <header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 id="ideas-title" class="text-2xl font-bold">Ideas</h1>
                    <p class="mt-2 text-sm text-muted-foreground">Keep track of the ideas you want to work on.</p>
                </div>
                <button type="button" onclick="document.getElementById('create-idea').showModal()"
                    class="inline-flex items-center rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground transition hover:bg-primary/85">
                    Create idea
                </button>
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
            <a href="{{ route('idea.show', $idea) }}"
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

        <x-idea.modal name="create-idea" title="Create Idea">
            <form x-data="{
                status: 'pending',
                newLink: '',
                links: @js(old('links', [])),
                newStep: '',
                steps: @js(old('steps', [])),
            }" action="{{ route('ideas.store') }}" method="POST" class="idea-form"
                enctype="multipart/form-data">
                @csrf
                <div class="idea-form-fields">
                    <div class="form-field">
                        <label for="idea-title" class="form-label">Title</label>
                        <input id="idea-title" name="title" type="text" class="form-input"
                            placeholder="Give your idea a name" value="{{ old('title') }}" maxlength="255" required
                            autofocus>
                        @error('title')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-field">
                        <label for="idea-description" class="form-label">Description</label>
                        <textarea id="idea-description" name="description" class="form-input form-textarea" rows="3"
                            placeholder="What is the idea about?">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-field">
                        <label for="idea-image" class="form-label">Upload image <span
                                class="form-optional">Optional</span></label>
                        <input type="file" name="image" id="idea-image" accept="image/*"
                            aria-describedby="idea-image-hint"
                            class="block w-full cursor-pointer rounded-lg border border-dashed border-border bg-background px-3.5 py-3 text-sm text-muted-foreground outline-none transition hover:border-primary/50 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/20 file:mr-4 file:cursor-pointer file:rounded-md file:border-0 file:bg-primary file:px-3 file:py-2 file:text-sm file:font-semibold file:text-primary-foreground hover:file:bg-primary/85">
                        <p id="idea-image-hint" class="form-hint">Choose an image from your device.</p>
                        @error('image')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="idea-form-grid">
                        <div class="form-field" x-data="{ status: @js(old('status', App\IdeaStatus::PENDING->value)) }">
                            <label for="idea-status" class="form-label">Status</label>
                            <select id="idea-status" name="status" x-model="status" class="form-input form-select"
                                required>
                                @foreach (App\IdeaStatus::cases() as $status)
                                    <option value="{{ $status->value }}" @selected(old('status', App\IdeaStatus::PENDING->value) === $status->value)>
                                        {{ $status->label() }}
                                    </option>
                                @endforeach
                            </select>

                            <input type="hidden" :value="status">

                            @error('status')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-field">
                            <label for="idea-image-path" class="form-label">Image path <span
                                    class="form-optional">Optional</span></label>
                            <input id="idea-image-path" name="image_path" type="text" class="form-input"
                                placeholder="images/idea-cover.jpg" value="{{ old('image_path') }}" maxlength="255">
                            @error('image_path')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="idea-links" class="form-label">Links <span
                                class="form-optional">Optional</span></label>

                        <template x-for="(link, index) in links" :key="index">
                            <div class="flex items-center gap-2">
                                <input type="url" name="links[]" x-model="links[index]" class="form-input"
                                    :aria-label="`Link ${index + 1}`" readonly>
                                <button type="button" class="form-add-link" @click="links.splice(index, 1)"
                                    :aria-label="`Remove link ${index + 1}`">
                                    Remove
                                </button>
                            </div>
                        </template>
                        <div class="flex items-center gap-2">
                            <input type="url" id="idea-links" x-model="newLink" class="form-input"
                                placeholder="https://example.com">
                            <button type="button" class="form-add-link"
                                @click="links.push(newLink.trim()); newLink = ''" :disabled="!newLink.trim()">
                                Add
                            </button>
                        </div>
                        <p class="form-hint">Enter a URL and select Add.</p>
                        @error('links.*')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-field">
                        <label for="idea-steps" class="form-label">Steps <span
                                class="form-optional">Optional</span></label>

                        <template x-for="(step, index) in steps" :key="index">
                            <div class="flex items-center gap-2">
                                <input type="text" name="steps[]" x-model="steps[index]" class="form-input"
                                    :aria-label="`Step ${index + 1}`" readonly>
                                <button type="button" class="form-add-link" @click="steps.splice(index, 1)"
                                    :aria-label="`Remove step ${index + 1}`">
                                    Remove
                                </button>
                            </div>
                        </template>
                        <div class="flex items-center gap-2">
                            <input type="text" id="idea-steps" x-model="newStep" class="form-input"
                                placeholder="Describe a step" maxlength="255"
                                @keydown.enter.prevent="if (newStep.trim()) { steps.push(newStep.trim()); newStep = '' }">
                            <button type="button" class="form-add-link"
                                @click="steps.push(newStep.trim()); newStep = ''"
                                :disabled="!newStep.trim() || newStep.trim().length > 255">
                                Add
                            </button>
                        </div>
                        <p class="form-hint">Enter a step and select Add.</p>
                        @error('steps.*')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="idea-form-actions">
                    <button type="button" class="form-cancel"
                        onclick="this.closest('dialog').close()">Cancel</button>
                    <button type="submit" class="idea-form-submit">Create idea</button>
                </div>
            </form>
        </x-idea.modal>

        @if ($errors->any())
            <script>
                document.getElementById('create-idea').showModal();
            </script>
        @endif
    </section>
</x-layout>
