@extends('layouts.adminLayout')
@section('title', 'Create Categories')
@section('content')
<form method="POST" action="{{route('categories.store') }}">
    @csrf
    <label class="form-label">Category Name:</label>
    <input class="form-control" type="text" name="name">
    <br>
    <button class="btn btn-primary btn-sm px-3" type="submit"> Save </button>
</form>
@endsection