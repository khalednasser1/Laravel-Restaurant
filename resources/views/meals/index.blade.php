@extends('layouts.adminLayout')
@section('title', "Meals")
@section('content')
<h1>All Meals</h1>
<a href="{{route('meals.create')}}" class="btn btn-primary mb-3">Add Meal</a>
<div class="table-responsive">
    <table class="table table-primary">
        <thead>
            <tr>
                <th scope="col">Name</th>
                <th scope="col">Image</th>
                <th scope="col">Category</th>
                <th scope="col">Price</th>
                <th scope="col">Descripton</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($meals as $meal )
            <tr class="">
                <td>{{$meal->name}}</td>

                <td>@if($meal->image)
                    <img src="{{ asset('storage/' . $meal->image) }}" width="80">
                    @endif
                </td>
                <td>{{$meal->category->name}}</td>
                <td>{{$meal->price}}</td>
                <td>{{$meal->description}}</td>
                <td>

                    <a href="{{ route('meals.edit', $meal) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('meals.destroy', $meal) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach

            </tr>
        </tbody>
    </table>
</div>

@endsection