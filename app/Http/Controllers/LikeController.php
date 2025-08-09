<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\post;
use App\Models\User;
use App\Models\like;


class LikeController extends Controller
{
    public function likes(Request $request,$id){
         $user = Auth::user()->id;

        $db_value =like::where('user_id',$user)->where('post_id',$id)->first();
        
         
        if ($db_value) {
            if ($db_value->role) {
                if ($request->like == $db_value->role) {
                    $db_value->role = null;
                    $db_value->save();
                }
                elseif($request->like != $db_value->role){
                    $db_value->role = $request->like;
                    $db_value->save();
                }
            }
            elseif($db_value->role == null){
                $db_value->role = $request->like;
                $db_value->save();
            }
            
        }else{
                $like = new like();
                $like->post_id = $id;
                $like->user_id = $user;
                $like->role = $request->like;
                $like->save();
        }

        return back();
    }
}
