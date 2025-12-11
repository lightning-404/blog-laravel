@extends('layouts.app')

@section('content')
<h1>Add Blog</h1>

{{-- التنبيه بالأخطاء --}}
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Title</label>
        <input name="title" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Content</label>
        <textarea name="content" class="form-control" rows="5" required></textarea>
    </div>

    <div class="mb-3">
        <label>Image</label>
        <input type="file" name="image" class="form-control" required>
    </div>

    {{-- Categories --}}
    <div class="mb-3">
        <label class="fw-semibold">Categories</label>

        @if($categories->count() == 0)
            <p class="text-muted">لا توجد فئات. قم بإضافة فئة من لوحة التحكم.</p>
        @else
            @foreach ($categories as $cat)
                <label class="d-block">
                    <input type="checkbox" name="categories[]" value="{{ $cat->id }}">
                    {{ $cat->name }}
                </label>
            @endforeach
        @endif
    </div>

    <button class="btn btn-primary">Save</button>

</form>
@endsection
