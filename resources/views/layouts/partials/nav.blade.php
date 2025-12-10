<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}"><i class="fas fa-dumbbell"></i> GymZone</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('home') }}">🏠 Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('programs') }}">💪 Programs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('plans') }}">💳 Plans</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('trainers') }}">🧍 Trainers</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('bmi') }}">⚖️ BMI Calculator</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('blogs') }}">📰 Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact') }}">📞 Contact Us</a>
                </li>
            </ul>
            <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
                <i class="fas fa-moon" id="themeIcon"></i>
                <span id="themeText">Dark</span>
            </button>
            @guest
                <a href="{{ route('login') }}" class="btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </a>
            @endguest

            @auth
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn-login">
                        <i class="fas fa-sign-out-alt me-2"></i>{{ auth()->user()->name }}
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>
