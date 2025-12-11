@extends('layouts.app')

@section('content')
<h1>Edit Category</h1>

<form action="{{ route('admin.categories.update', $category) }}" method="POST">
    @csrf @method('PUT')

    <div class="mb-3">
        <label>Name</label>
        <input name="name" class="form-control" value="{{ $category->name }}">
    </div>

    <button class="btn btn-primary">Update</button>
</form>

@endsection
