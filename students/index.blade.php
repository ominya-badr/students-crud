@extends('layouts.app')
@section('content')
@if (session('success'))
    <div class="alert alert-success">{{session('success')}}</div>
@endif
    <a href="{{route('students.create')}}" class="btn btn-primary mb-3">Add Product</a>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Phone</th>
                <th scope="col">Image</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)

            <tr>
                <td>{{$student->id}}</td>
                <td>{{$student->name}}</td>
                <td>{{$student->email}}</td>
                <td>{{$student->phone}}</td>
                <td>
                    @if ($student->image)
                        <img
                            src="{{asset('storage/'. $student->image)}}"
                            class="img-fluid rounded-top"
                            alt=""
                            width="80px"
                        />
                    @endif
                </td>
                <td>
                    <a href="{{route('students.edit',$student->id)}}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{route('students.destroy',$student->id)}}" method="POST" style="display: inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
