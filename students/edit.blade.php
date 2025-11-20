@extends('layouts.app')
@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{$error}}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.update', $student->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Name</label>
            <input type="text" class="form-control" name="name" id="exampleInputEmail1" aria-describedby="emailHelp"
                value="{{ old('name',$student->name) }}">
            <div class="mb-3">
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Email</label>
                    <input type="email" class="form-control" value="{{ old('email',$student->email) }}" name="email"
                        id="exampleInputEmail1" aria-describedby="emailHelp">
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Phone</label>
                        <input type="number" name="phone" value="{{ old('phone',$student->phone) }}" class="form-control"
                            id="exampleInputPassword1">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Choose Image</label>
                        <input type="file" class="form-control" name="image" aria-describedby="fileHelpId" />
                    </div>
                </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
    </form>
@endsection
