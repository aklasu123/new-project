<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;

class HomeController extends Controller
{
    public function homepage(){
        
        $post = Post::all();
        return view('home.homepage',compact('post'));
     }
 
     public function post_page(){
         return view('admin.post_page');
     }

     public function create_post(){
 
        return view('home.create_post');
    }

    public function post_details($id){
 
        $post=Post::find($id);

        return view('home.post_details',compact('post'));
    }


    public function my_post(){
        $user=Auth::user();
        $userid=$user->id;
        $data=Post::where('user_id','=',$userid)->get();
        return view('home.my_post',compact('data'));
    }

    public function results(Request $request){
        $post = Post::where('title','like', '%' . request('query'). '%' )->get();
       
       return view('home.results')->with('post',$post)
                                  ->with('title','search results:'. request('query'))
                                  ->with('query',request('query'));
   }

   public function update_page(Request $request,$id){
    $data = Post::find($id);
    return view('home.update_page',compact('data'));
}
}
