<?php

namespace App\Http\Controllers;

use App\Models\post;
use App\Models\User;
use App\Models\view;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Session;

class indexcontroller extends Controller
{
    public function index_page(){
        $post = post::all();
        $user = User::all();
        return view('blog.index',['post',$post],['user',$user]);
    }

    public function views(Request $request, $id){
        
        $views = post::find($id);
        $views->increment('views');
        $views->save();
    }
    public function likes(Request $request,$id){
        $user = User::find(Auth::user()->id);

        $post=post::find($id)->get('');

        
        if ($request->has('like')) {
            $post->user_liked_id = $user->id;
            $post->increment('likes');
        $post->save();
        }
        
    }
}
