<?php

namespace App\Http\Controllers;

use App\Models\post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class PostController extends Controller
{
    public function postPage(){
        return view('blog.post');
    }

    public function upload_post(Request $request){
        $user = User::find(Auth::user()->id);

        $post= new post();

        if($request->hasfile('img'))
        {
            $file = $request->file('img');
            $name=$file->getClientOriginalName();
            $filename = time().'.'.$name;
            $file->move(public_path('/uploads/posts/'), $filename);

        $post->image=$filename;
        $post->detail=$request->detail;
        
        $user->post()->save($post);

        }

        return redirect('/showPost')->with('success','Your Data has been Added Success ');
    }
}
