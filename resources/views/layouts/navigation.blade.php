<nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(120deg, #1e293b, #0f172a);">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
            <span class="text-primary">My</span>Blog
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarMain" aria-controls="navbarMain"
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}"
                       href="{{ route('home') }}">
                        الرئيسية
                    </a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('favorites.index') ? 'active fw-semibold' : '' }}"
                           href="{{ route('favorites.index') }}">
                            مفضلتي
                        </a>
                    </li>
                    @if(auth()->user()->is_admin)
                        <li class="nav-item">
                            <a class="nav-link {{ str_starts_with(request()->path(), 'admin') ? 'active fw-semibold' : '' }}"
                               href="{{ route('admin.blogs.index') }}">
                                لوحة التحكم
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>

           
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                @auth
                    <li class="nav-item me-3">
                        <span class="navbar-text text-light">
                            أهلاً، {{ auth()->user()->name }}
                        </span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-light btn-sm pill-btn">
                                تسجيل الخروج
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item me-2">
                        <a class="btn btn-outline-light btn-sm pill-btn"
                           href="{{ route('login') }}">تسجيل الدخول</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light btn-sm pill-btn"
                           href="{{ route('register') }}">إنشاء حساب</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
