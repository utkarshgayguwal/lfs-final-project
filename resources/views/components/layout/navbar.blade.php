<nav class="border-b border-border px-6">
    <div class="max-w-7xl mx-auto h-16 flex items-center justify-between">
        <div>
            <a href="/"><img src="/images/idea-logo.png" alt="Idea Logo" width="250"></a>
        </div>
        <div class="flex gap-x-5 items-center">
            @auth
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-natural btn-secondary">Logout</button>
                </form>
            @endauth
            @guest
                <a href="/register">Register</a>
                <a href="/login" class="btn">Sign In</a>
            @endguest
        </div>
    </div>

</nav>
