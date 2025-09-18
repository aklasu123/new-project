<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;





class AdminController extends Controller
{
    public function index(){
        $post = Post::count();
        $user = User::count();
        $userType = User::count();
        if (Auth::user()) 
        {
           $post=Post::all();

            $usertype = Auth::user()->usertype;
          

            if ($usertype == 'user') { 
                return view('home.homepage');
            }

            else if ($usertype == 'admin') {
                return view('admin.adminhome',compact('user','userType','post'));
            }

            else{
                return redirect()->back();
            }
        }
    }

    public function homepage(){
        $post = Post::all();
        return view('home.homepage',compact('post'));
     }
 
     public function post_page(){
         return view('admin.post_page');
     }
 
     public function add_post(Request $request){
        
         $user=Auth::user();
 
         $user_id = $user->id;
 
         $name = $user->name;
 
         $usertype = $user->usertype;
 
         $post=new Post;
 
         $post->title = $request->title;
 
         $post->description = $request->description;
 
         $post->post_status = 'active';
  
         $post->user_id = $user_id;
 
         $post->name = $name;
 
         $post->usertype = $usertype;
 
         $image=$request->image;
 
         if($image){
  
         $imagename=time().'.'.$image->getClientOriginalExtension();
 
         $request->image->move('postimage',$imagename);
 
         $post->image = $imagename;
 
         }
 
         $post->save();
 
         return redirect()->back()->with('message','Post Added Successfully');
     }
 
     public function show_post(){
 
        $post = Post::all();
 
         return view('admin.show_post',compact('post'));
     }
 
     public function del_post($id){
 
         $post = Post::find($id);
 
         $post->delete();
 
         return redirect()->back()->with('message','Post Deleted Successfully');
     }
 
     public function edit_page($id){
  
         $post=Post::find($id);
 
         return view('admin.edit_page',compact('post'));
     }
 
     public function update_post(Request $request,$id){
 
         $post=Post::find($id);
 
         $data->title=$request->title;
 
         $data->description=$request->description;
 
         $image=$request->image;
 
         if($image){
 
         $imagename=time().'.'.$image->getClientOriginalExtension();
 
         $request->image->move('postimage',$imagename);
 
         $data->image = $imagename;
 
 
         }
 
         $data->save();
 
         return redirect()->back();
     }
 
     public function post_details($id){
 
         $post=Post::find($id);
 
         return view('home.post_details',compact('post'));
     }
 
     public function create_post(){
 
         return view('home.create_post');
     }
 
     public function user_post(Request $request){
 
         $user=Auth::user();
 
         $userid=$user->id;
 
         $username=$user->name;
 
         $usertype=$user->usertype;
 
         $post = new Post;
 
         $post->title = $request->title;
 
         $post->description = $request->description;
 
         $post->user_id=$userid;
 
         $post->name=$username;
 
         $post->usertype=$usertype;
 
         $post->post_status='pending';
 
         $image=$request->image;
 
         if($image){
 
             $imagename=time().'.'.$image->getClientOriginalExtension();
     
             $request->image->move('postimage',$imagename);
     
             $post->image = $imagename;
 
         }
 
         $post->save();
 
         Alert::success('congrats','You have Added the data successfully');
 
         return redirect()->back();
     }
 
     public function my_post(){
         $user=Auth::user();
         $userid=$user->id;
         $data=Post::where('user_id','=',$userid)->get();
         return view('home.my_post',compact('data'));
     }
 
     public function delete($id){
     
         $data = Post::find($id);
 
         $data->delete();
 
         return redirect()->back()->with('message','Post deleted Successfully');
     } 
 
     public function update_page(Request $request,$id){
         $data = Post::find($id);
         return view('home.update_page',compact('data'));
     }
 
     public function update_post_data(Request $request,$id){
         $data = Post::find($id);
 
         $data->title = $request->title;
 
         $data->description = $request->description;
 
         $image=$request->image;
 
         if($image){
 
             $imagename=time().'.'.$image->getClientOriginalExtension();
     
             $request->image->move('postimage',$imagename);
     
             $post->image = $imagename;
 
         }
 
         $data->save();
 
         return redirect()->back()->with('message','Post updated Successfully');
     }

     public function results(Request $request){
        $post = Post::where('title','like', '%' . request('query'). '%' )->get();
       
       return view('home.results')->with('post',$post)
                                  ->with('title','search results:'. request('query'))
                                  ->with('query',request('query'));
   }
 }
 
 

