@extends('layouts.app')

@section('content')

    
    <div class="hero-section">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <h1>منصة المقالات – Blog</h1>
                <p>تصفح أحدث التدوينات، اختر التصنيفات، وقم بحفظ ما تحب في مفضلتك ✨</p>
            </div>
            <div class="text-md-end">
                @auth
                    <span class="badge bg-light text-dark">
                        مستخدم مسجّل: {{ auth()->user()->name }}
                    </span>
                @else
                    <span class="badge bg-light text-dark">
                        زائر – يمكنك تسجيل الدخول لحفظ المفضلات ⭐
                    </span>
                @endauth
            </div>
        </div>
    </div>

    {{-- شريط الفئات --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 18px;">
        <div class="card-body d-flex flex-wrap align-items-center gap-2">
            <strong class="me-2">التصنيفات:</strong>

            <a href="{{ route('home') }}"
               class="btn btn-sm pill-btn {{ !isset($category) ? 'btn-gradient text-white' : 'btn-outline-secondary' }}">
                الكل
            </a>

            @foreach ($categories as $cat)
                <a href="{{ route('blogs.byCategory', $cat->id) }}"
                   class="btn btn-sm pill-btn
                    @isset($category)
                        {{ $category->id === $cat->id ? 'btn-gradient text-white' : 'btn-outline-secondary' }}
                    @else
                        btn-outline-secondary
                    @endisset">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- قائمة المدونات --}}
    @if($blogs->count() === 0)
        <div class="alert alert-info shadow-sm">
            لا توجد تدوينات حالياً.
        </div>
    @else
        <div class="row g-4">
            @foreach ($blogs as $blog)
                <div class="col-md-4">
                    <div class="card-blog h-100">
                        @if($blog->image)
                            <img src="{{ asset('storage/' . $blog->image) }}"
                                 class="w-100"
                                 alt="{{ $blog->title }}"
                                 style="height: 200px; object-fit: cover;">
                        @endif
                        <div class="p-3 d-flex flex-column h-100">
                            <h5 class="mb-2">{{ $blog->title }}</h5>

                            <div class="mb-2">
                                @foreach ($blog->categories as $cat)
                                    <span class="badge badge-category me-1">{{ $cat->name }}</span>
                                @endforeach
                            </div>

                            <p class="text-muted mb-3" style="flex-grow: 1;">
                                {{ \Illuminate\Support\Str::limit($blog->content, 100) }}
                            </p>

                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('blogs.show', $blog->id) }}"
                                   class="btn btn-sm btn-gradient pill-btn">
                                    اقرأ المزيد
                                </a>

                                @auth
                                    @php
                                        $isFavorite = auth()->user()
                                            ->favoriteBlogs()
                                            ->where('blog_id', $blog->id)
                                            ->exists();
                                    @endphp
                                    <form action="{{ route('blogs.favorite', $blog->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-warning pill-btn">
                                            <span class="fav-star">
                                                {{ $isFavorite ? '★' : '☆' }}
                                            </span>
                                        </button>
                                    </form>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        
        <div class="mt-4">
            {{ $blogs->links() }}
        </div>
    @endif

@endsection
