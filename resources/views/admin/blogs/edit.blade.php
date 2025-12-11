@extends('layouts.app')

@section('content')
<h1>Edit Blog</h1>

<form action="{{ route('admin.blogs.update', $blog) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div class="mb-3">
        <label>Title</label>
        <input name="title" class="form-control" value="{{ $blog->title }}">
    </div>

    <div class="mb-3">
        <label>Content</label>
        <textarea name="content" class="form-control" rows="5">{{ $blog->content }}</textarea>
    </div>

    <div class="mb-3">
        <label>Image</label><br>
        <img src="{{ asset('storage/' . $blog->image) }}" width="120" class="mb-2">
        <input type="file" name="image" class="form-control">
    </div>

    <div class="mb-3">
        <label>Categories</label><br>
        @foreach($categories as $cat)
            <label>
                <input 
                    type="checkbox" 
                    name="categories[]" 
                    value="{{ $cat->id }}"
                    {{ $blog->categories->contains($cat->id) ? 'checked' : '' }}
                > 
                {{ $cat->name }}
            </label><br>
        @endforeach
    </div>

    <button class="btn btn-primary">Update</button>
</form>

@endsection
