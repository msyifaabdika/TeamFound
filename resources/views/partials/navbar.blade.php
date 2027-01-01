<nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container py-2">
        <a class="navbar-brand fw-bold fs-4" href="/">
            Team<span class="text-primary">Found.</span>
        </a>

        <div class="ms-auto d-flex gap-2 align-items-center">
            @auth
                <span class="fw-semibold">
                    {{ Auth::user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary">
                    Masuk
                </a>
                <a href="#" class="btn btn-primary">
                    Daftar
                </a>
            @endauth
        </div>
    </div>
</nav>
