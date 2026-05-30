@extends('navbar')

@section('content')
    <h4>Welcome to Login Page</h4>
    <div class="card col-6 mx-auto my-auto px-2">
        <h4 class="text-center my-3">Register</h4>
        <div>
            @if (isset($message))
                <div class="mx-auto alert alert-{{$status ? 'success' : 'danger'}}">{{$message}}</div>
            @endif

            @if (isset($errors))
                <div class="text-sm fw-bold text-danger text-center">{{$errors->first('email')}}</div>
            @endif
        </div>
        <form action="login" method="post">
            @csrf
            <div class="form-group mb-2">
                <label for="">E-mail Address</label>
                <input type="email" class="form-control" name="email" value="{{old('email')}}">
            </div>
            <div class="form-group mb-2">
                <label for="">Password</label>
                <input type="text" class="form-control" name="password" value="{{old('password')}}">
            </div>
            <div class="form-group mb-2">
                <button class="btn btn-primary px-3">Login</button>
            </div>
        </form>
    </div>    
@endsection