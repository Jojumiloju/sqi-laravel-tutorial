<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;

class userController extends Controller
{
    // Access modifiers = public, private and protected
    public function index() {
    $username = 'Joy Gladys';
    // first method = with method
    // return view('home')->with('name', $username);

    // Second method = compact method
    // return view('home', compact('username'));

    // Third method = Direct method
    return (view('home', [
        'name' => $username
    ]));
    }

    public function register(Request $request){
        // Validate user input
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:5|max:20',
            'email' => 'required|email|unique:users',
            'phone_number' => ['required', 'unique:'.User::class],
            'password' => ['required', 'min:8']
        ]);
    if ($validator->fails()) {
        return view('home', [
            'status' => true,
            'errors' => $validator->errors()
        ]);
    } else {
        $register = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone_number' => $request->phone_number,
        'password' => $request->password
        ]);
        if ($register){
            return view('login');
        } else {
            return view('home', [
                'status' => false,
                'message' => 'Account creation failed. Please try again'
        ]);
    }
    }
    //CORS - Cross Origin Resource Sharing
    //CSRF - Cross Site Resource Forgery
}

    public function displayLogin(){
        return view('login');
    }

    // public function login(Request $request){
    //     // How to fetch from the database
    //     // User::all(); // get all the users in the database
    //     // User::where('id', 1)->get();
    //     // User::where('email', 'jomilojuolubosi2020@gmail.com')->first();
    //     // User::where('email', 'jomilojuolubosi2020@gmail.com')->last();

    //     $validator = Validator::make($request->all(), [
    //         'email' => 'required|email',
    //         'password' => 'required'
    //     ]);
    //     if ($validator->fails()) {
    //        return view('login', [
    //         'status' => false,
    //         'errors' => $validator->errors()
    //        ]);
    //     } else {
    //         $user = User::where('email', $request->email)->first();
    //     if ($user){
    //         $verify = password_verify($request->password, $user->password);
    //         if ($verify){
    //             // return view('dashboard')->with('user', 'Joy');
    //             //the page url with stay as login
    //             //view() uses the name of the file

    //             // return redirect('/dashboard')->with('user', 'Joy') 
    //             //redirect() uses the path of the route

    //             return Redirect::route('dashboard')->with('user', 'Joy');
    //             //This method saves the data sent with route in a session
    //             //Redirect::route() uses the name of the route (you can specify names for routes in the web.php file)
    //             // data sent throught this method has to be accessed using session['variable_name'] in the blade.php file
    //         } else {
    //             return view('login', [
    //                 'status' => false,
    //                 'message' => 'The provided credentials are incorrect'
    //             ]);
    //         }
    //     }else{
    //         return view('login', [
    //             'status' => false,
    //             'message' => 'The provided credentials do not exist in our records'
    //         ]);
    //     }
    //     }
    // }

    
    public function login(Request $request){
        // another validation method below $request->validate => it is best for authentication or proving that the user can have access to the page
        $details = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        if (Auth::attempt($details)) {
            $request->session()->regenerate(); // Generates a token using the provided credentials and saves it in the session
            return redirect('/dashboard');
        }
        return back()->withErrors([
            'email' => 'Provided credentials do not match our records'
        ])->onlyInput('email');
        // -withInput() return all the inputs; remember to add the value="{{old('password')}}" tag to the input element
        // ->onlyInput('email') return back only the input specified

        // $authenticate = Auth::attempt($request->all());
    }
}
