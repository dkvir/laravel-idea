<x-layout>
    <section class="form-page" aria-labelledby="register-title">
        <div class="form-card">
            <header class="form-header">
                <p class="form-eyebrow">Join Idea</p>
                <h1 id="register-title" class="form-title">Create your account</h1>
                <p class="form-description">Get started by creating your free account.</p>
            </header>

            <form class="form-fields" method="POST">
                @csrf
                <div class="form-field">
                    <label for="name" class="form-label">Name</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        autocomplete="name"
                        placeholder="Your name"
                        class="form-input"
                        value="{{ old('name') }}"
                        required
                    >
                    @error('name')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="email" class="form-label">Email address</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        autocomplete="email"
                        placeholder="you@example.com"
                        class="form-input"
                        value="{{ old('email') }}"
                        required
                    >
                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="password" class="form-label">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="new-password"
                        placeholder="Create a password"
                        class="form-input"
                        required
                    >
                    @error('password')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="form-submit">Create account</button>
            </form>

            <p class="form-footer">
                Already have an account?
                <a href="/login" class="form-link">Sign in</a>
            </p>
        </div>
    </section>
</x-layout>
