@extends('layouts.app')

@section('content')
<h1>Add Category</h1>

<form action="{{ route('admin.categories.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Name</label>
        <input name="name" class="form-control">
    </div>

    <button class="btn btn-primary">Save</button>
</form>

@endsection
