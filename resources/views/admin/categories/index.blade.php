@extends('layouts.app')

@section('content')
<h1>Categories</h1>

<a href="{{ route('admin.categories.create') }}" class="btn btn-primary mb-3">+ Add Category</a>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Name</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($categories as $cat)
        <tr>
            <td>{{ $cat->name }}</td>
            <td>
                <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete category?')">Delete</button>
                </form>

            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $categories->links() }}
@endsection
