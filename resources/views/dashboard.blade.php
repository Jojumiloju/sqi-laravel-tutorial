@extends('navbar')

@section('content')
    <div>
        <h4>Welcome to Dashboard {{session('user')}}</h4>

        <div class="card mx-auto col-6 px-2 py-1 my-5">
            @if (session('post-status'))
                <span class="text-sm text-{{session('post-status') ? 'success' : 'danger'}}">Post uploaded successfully</span>
            @endif
                

            <h5 class="lead">Create a post</h5>

            <form action="/upload" method="post" enctype="multipart/form-data">
                {{-- enctype="multipart/form-data" in php expects form inputs as files and texts, not only as text --}}
                @csrf
                <div class="form-group mb-2">
                    <label for="">Post Title</label>
                    <input type="text" name="title" id="" value="{{old('title')}}">
                    @if (session('errors'))
                        <span class="text-danger text-sm fw-bold">{{session('errors')->first('title')}}</span>                        
                    @endif
                </div>
                <div class="form-group mb-2">
                    <label for="">Body</label>
                    <textarea class="form-control" name="body" id="" cols="30" rows="10" value="{{old('body')}}"></textarea>
                    @if (session('errors'))
                        <span class="text-danger text-sm fw-bold">{{session('errors')->first('body')}}</span>                        
                    @endif
                </div>
                <div class="form-group mb-2">
                    <label for="">Uplade an image</label>
                    <input type="file" name="image" class="form-control">
                    @if (session('errors'))
                        <span class="text-danger text-sm fw-bold">{{session('errors')->first('image')}}</span>                        
                    @endif
                </div>
                <div class="form-group">
                    <button class="btn btn-md bg-primary w-100 text-light py-1">Upload</button>
                </div>
            </form>
            </div>
        </div>
    </div>
@endsection