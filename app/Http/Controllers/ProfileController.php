<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ProfileController extends Controller
{
    public function profilePage(){
        return view('blog.profile');
    }

    public function upload_profile(Request $request){
        $user = User::find(Auth::user()->id);

        if ($request->hasFile('img')) {
            $file = $request->file('img');
            $extention = $file->getClientOriginalName();
            $filename = time().'.'.$extention;
            $file->move(public_path('/uploads/profiles/'),$filename);

            $user->image = $filename;

            $user->save();
        }

        return redirect('/showprofile')->with('success','Your Profile has been Added Successfully ');


    }
}
