<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;





class AdminController extends Controller
{
    public function index(){
        $postCount = Post::count();
        $user = User::count();
        
        if (Auth::user()) 

        {
           $post=Post::all();

            $usertype = Auth::user()->usertype;
          

            if ($usertype == 'user') { 
                return view('home.homepage');
            }

            else if ($usertype == 'admin') {
                return view('admin.adminhome',compact('user','postCount'));
            }

            else{
                return redirect()->back();
            }
        }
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
 
    
 
     public function delete($id){
     
         $data = Post::find($id);
 
         $data->delete();
 
         return redirect()->back()->with('message','Post deleted Successfully');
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

     
 }
 
 

