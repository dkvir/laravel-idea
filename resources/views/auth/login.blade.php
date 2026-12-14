<x-layout>
    <section class="form-page" aria-labelledby="login-title">
        <div class="form-card">
            <header class="form-header">
                <p class="form-eyebrow">Welcome back</p>
                <h1 id="login-title" class="form-title">Sign in</h1>
            </header>

            <form class="form-fields" method="POST" action="/login">
                @csrf
                <div class="form-field">
                    <label for="email" class="form-label">Email address</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        autocomplete="email"
                        placeholder="you@example.com"
                        value="{{ old('email') }}"
                        class="form-input"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="password" class="form-label">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        placeholder="Enter your password"
                        class="form-input"
                        required
                    >
                </div>

                <button type="submit" class="form-submit" data-test="login-button">Sign in</button>
            </form>

            <p class="form-footer">
                Don't have an account?
                <a href="/register" class="form-link">Sign up</a>
            </p>
        </div>
    </section>
</x-layout>
