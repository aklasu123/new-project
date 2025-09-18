<!DOCTYPE html>
<html lang="en">
   <head>

   <style type="text/css">

    .div_deg{
       text-align: center; 
       background-color: black;
    }

    .head_deg{
       font-size: 30px;
       font-weight: bold;
       color: white;
       padding: 30px;
    }

    label{
        display: inline-block;
        width: 200px;
        color: white;
        font-size: 18px;
        font-weight: bold;
    }

    .field_deg{
        padding: 25px;
    }

    .img_deg{
        margin: auto;
    }

   </style>
      <!-- basic -->
    <base href="/public">
     @include('home.homecss')

   </head>
   <body>
   @include('home.nav')
      <!-- header section start -->
      <div class="header_section">
       @include('home.carousel')
       <div class="div_deg">

       @if(session()->has('message'))

     <div class="alert alert-success">

    <button type="button" class="close" data-dismiss="alert" aria-hideen="true">x</button>

     {{session()->get('message')}}

</div>
@endif

     <h3 class="head_deg">Add Post</h3>

     <form action="{{url('update_post_data',$data->id)}}" method="POST" enctype="multipart/form-data">

     @csrf

     <div class="field_deg">
        <label>Title</label>
        <input type="text" name="title" value="{{$data->title}}">
     </div>

     <div class="field_deg">
        <label>Description</label>
        <textarea name="description" value="{{$data->description}}" ></textarea>
     </div>

     <div class="field_deg">
        <label>Current Image</label>
        <img class="img_deg" height="150" width="250" src="/postimage/{{$data->image}}" >
     </div>

     <div class="field_deg">
        <label> Change Current Image</label>
        <input type="file" name="image">
     </div>

     <div class="field_deg">
        <input type="submit"  class="btn btn-outline-secondary">
     </div>

     </form>

     </div>
      
      </div>
     
      @include('home.footer')   
   </body>
</html>