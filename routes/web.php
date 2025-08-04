<?php
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
Route::get('/', function () {
    return view('welcome');
});
//only used to setup the sanctum tokens which are used to authrize users at first 
Route::get('/setup', function (Request $request) {
    $credentials = [
        'email' => 'admin@admin.com',
        'password' => 'password'
    ];
    if (!Auth::attempt($credentials)) {//check if the user exits
        //create the user
        $user = new \App\Models\User();
        $user->name = 'Admin';
        $user->email = $credentials['email'];
        $user->password = Hash::make($credentials['password']);
        $user->save();
        //the first time you create the user you give them the token
        if(Auth::attempt($credentials)){
            //the tokens are also hashed like a password so we can get them only when we first create them using plainTextToken
            $adminToken=$request->user()->createToken("admin-token",["create","update","delete"]);//admin can do everything
            $updateToken=$request->user()->createToken("update-token",["create","update"]);    
            $basicToken=$request->user()->createToken("basic-token",["read"]);//can only read data    
            return[
                "admin"=>$adminToken->plainTextToken,
                "update"=>$updateToken->plainTextToken,
                "basic"=>$basicToken->plainTextToken,   
            ];      
        }
    }
});