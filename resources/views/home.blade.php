@extends('navbar')

@section('Dashboard-button')
    <li class="nav-item">
        <a class="nav-link" href="/dashboard">Dashboard</a>
      </li>
@endsection

@section('content')
    <h4>Welcome to laravel class</h4>
    <p>Welcome onboard, new student</p>

    <div class="card col-6 mx-auto my-auto px-2">
        <h4 class="text-center my-3">Register</h4>
        <div>
            @if (isset($message))
                <div class="mx-auto alert alert-{{$status ? 'success' : 'danger'}}">{{$message}}</div>
            @endif
        </div>
        <form action="register" method="post">
            @csrf
            <div class="form-group mb-2">
                <label for="">Name</label>
                <input type="text" class="form-control" name="name">
                <div>
                    @if ($errors->first('name'))
                        <span class="text-danger text-sm">{{$errors->first('name')}}</span>
                    @endif
                </div>
            </div>
            <div class="form-group mb-2">
                <label for="">E-mail Address</label>
                <input type="email" class="form-control" name="email">
                <div>
                    @if ($errors->first('email'))
                        <span class="text-danger text-sm">{{$errors->first('email')}}</span>
                    @endif
                </div>
            </div>
            <div class="form-group mb-2">
                <label for="">Phone Number</label>
                <input type="text" class="form-control" name="phone_number">
                <div>
                    @if ($errors->first('phone_number'))
                        <span class="text-danger text-sm">{{$errors->first('phone_number')}}</span>
                    @endif
                </div>
            </div>
            <div class="form-group mb-2">
                <label for="">Password</label>
                <input type="password" class="form-control" name="password">
                <div>
                    @if ($errors->first('password'))
                        <span class="text-danger text-sm">{{$errors->first('password')}}</span>
                    @endif
                </div>
            </div>
            <div class="form-group mb-2">
                <button class="btn btn-primary px-3">Register</button>
            </div>
        </form>
    </div>
@endsection
