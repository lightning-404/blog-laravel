@extends('layouts.app')

@section('content')

    <a href="{{ route('home') }}" class="btn btn-link mb-3">
        ← العودة إلى جميع التدوينات
    </a>

    <div class="card border-0 shadow-sm" style="border-radius: 22px; overflow: hidden;">
        @if($blog->image)
            <img src="{{ asset('storage/' . $blog->image) }}"
                 class="w-100"
                 alt="{{ $blog->title }}"
                 style="max-height: 350px; object-fit: cover;">
        @endif

        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h1 class="h3 mb-0">{{ $blog->title }}</h1>

                {{-- زر المفضلة --}}
                @auth
                    @php
                        $isFavorite = auth()->user()
                            ->favoriteBlogs()
                            ->where('blog_id', $blog->id)
                            ->exists();
                    @endphp
                    <form action="{{ route('blogs.favorite', $blog->id) }}" method="POST">
                        @csrf
                        <button class="btn pill-btn {{ $isFavorite ? 'btn-warning' : 'btn-outline-warning' }}">
                            <span class="fav-star">
                                {{ $isFavorite ? '★' : '☆' }}
                            </span>
                            {{ $isFavorite ? 'إزالة من المفضلة' : 'إضافة إلى المفضلة' }}
                        </button>
                    </form>
                @else
                    <span class="text-muted">
                        قم <a href="{{ route('login') }}">بتسجيل الدخول</a> لإضافة التدوينة إلى المفضلة ⭐
                    </span>
                @endauth
            </div>

            {{-- الفئات --}}
            <div class="mb-3">
                @foreach ($blog->categories as $cat)
                    <span class="badge badge-category me-1">{{ $cat->name }}</span>
                @endforeach
            </div>

            <hr>

            <div class="mt-3" style="white-space: pre-wrap; line-height: 1.7;">
                {{ $blog->content }}
            </div>
        </div>
    </div>

@endsection
