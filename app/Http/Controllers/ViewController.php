<?php

namespace App\Http\Controllers;

use App\Models\post;
use App\Models\view;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ViewController extends Controller
{
    public function views($id){
        $user = Auth::user()->id;

        $db_value =view::where('post_id',$id)->where('user_id',$user)->first();

        if ($db_value) {
            
            
        }else{
                $view = new view();
                $view->user_id = $user;
                $view->post_id = $id;
                $view->role = "view";
                $view->save();
        }

        $views =view::where('post_id',$id)->count('role');
        // $post = post::all(); 
        Session::put(['password' => $views]);
         
        return view('blog.index', get_defined_vars());
        return back();

    }
}
