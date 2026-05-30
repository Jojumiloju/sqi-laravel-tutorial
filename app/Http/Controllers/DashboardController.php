<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;

class DashboardController extends Controller
{
    public function index(){
        return view('dashboard');
    }

    public function upload(Request $request){
        $validator = Validator::make($request->all(), [
            'title' => 'required|max:50',
            'body' => 'required|max:1024',
            'image' => 'required|image'
        ]);

        if ($validator->fails()) {
            return Redirect::route('dashboard')->with('errors', $validator->errors());
        } else {
            // $request->hash_file('image); //checks if the form has a file
            // return $request->image->getClientOriginalName();
            // return $request-image->getClientOriginalExtension;
            $user_id = Auth::user()->id;
            $extension = $request->image->getClientOriginalExtension();
            $filename = time().$user_id.'.'.$extension;
            $file = $request->file('image');
            $upload = $file->storeAS('post_images', $filename, 'public');

            $saved = Post::create([
                'title' => $request->title,
                'body' => $request->body,
                'user_id' => Auth::user()->id,
                'image' => $filename
            ]);

            if ($saved) {
                return back()->with('post-status', true)->with('message', 'Post uploaded successfully');
            } else {
                return back()->with('post-status', false)->with('message', 'Error occured. Please try again');
            }
            
        }
    }
}
