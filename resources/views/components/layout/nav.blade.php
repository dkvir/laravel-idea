<nav class="border-b border-border px-6">
    <div class="max-w-7xl mx-auto h-16 flex items-center justify-between">
        <div class="logo">
            <a href="/" class="text-2xl font-bold">
                IDEA
            </a>
        </div>
        <div class="right-side flex items-center space-x-4">
            @guest
                <a href="/login" class="ml-4 text-sm font-medium hover:text-primary">
                    Sign In
                </a>
                <a href="/register" class="ml-4 text-sm font-medium bg-primary text-background px-4 py-2 rounded hover:bg-primary/80">
                    Register
                </a>
            @endguest

            @auth
                <p class="text-sm font-medium">
                    Welcome, {{ Auth::user()->name }}!
                </p>

                <form method="POST" action="/logout" class="inline">
                    @csrf
                    <button type="submit" class="ml-4 text-sm font-medium hover:text-primary cursor-pointer">
                        Logout
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
