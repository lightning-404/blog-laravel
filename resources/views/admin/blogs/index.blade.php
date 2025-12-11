

@extends('layouts.app')

@section('content')
<h1>All Blogs</h1>

<div class="d-flex justify-content-between mb-3">
    

    <div>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-success">
            + Add New Blog
        </a>

        <a href="{{ route('admin.blogs.trash') }}" class="btn btn-warning">
            Trash
        </a>

        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary ms-1">
            + Add Category
        </a>
    </div>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Title</th>
            <th>Categories</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($blogs as $blog)
        <tr>
            <td>{{ $blog->title }}</td>
            <td>
                @foreach ($blog->categories as $cat)
                    <span class="badge bg-info">{{ $cat->name }}</span>
                @endforeach
            </td>
            <td>
                <img src="{{ asset('storage/' . $blog->image) }}" width="80">
            </td>
            <td>
                <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Soft delete?')">Delete</button>
                </form>

            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $blogs->links() }}
@endsection
