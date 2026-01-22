@extends('layouts.adminLayout')
@section('title', 'Edit Categories')
@section( 'content')
<h1>Update Existing Category</h1>
<form action="{{ route('categories.update', $category) }}" method="post">
    @csrf @method("PUT")
    <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" class="form-control mt-5">
    <button type="submit" class="btn btn-warning btn-sm px-3 mt-3">Update</button>
</form>
@endsection