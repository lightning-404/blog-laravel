@extends('layouts.app')

@section('content')

    <div class="page-header d-flex justify-content-between align-items-center">
        <h1 class="h3 mb-0">مفضلتي ⭐</h1>
        <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary pill-btn">
            ← العودة للمدونة
        </a>
    </div>

    @if($blogs->count() === 0)
        <div class="alert alert-info shadow-sm">
            لا توجد تدوينات في المفضلة حتى الآن.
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
                                {{-- مجرد عرض، الحذف من المفضلة يمكن أن يكون من صفحة show --}}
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
