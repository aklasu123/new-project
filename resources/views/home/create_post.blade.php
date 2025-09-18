<!DOCTYPE html>
<html lang="en">
   <head>

   <style type="text/css">

    .div_deg{
       text-align: center; 
    }

    .head_deg{
       font-size: 30px;
       font-weight: bold;
       color: black;
       padding: 30px;
    }

    label{
        display: inline-block;
        width: 200px;
        color: black;
        font-size: 18px;
        font-weight: bold;
    }

    .field_deg{
        padding: 25px;
    }

   </style>
      <!-- basic -->

     @include('home.homecss')

   </head>
   <body>
   @include('home.nav')

   @include('home.carousel')
   
     @include('sweetalert::alert')

      <!-- header section start -->
      <div class="header_section">

       
     <div class="div_deg">

     <h3 class="head_deg">Add Post</h3>

     <form action="{{url('user_post')}}" method="POST" enctype="multipart/form-data">

     @csrf

     <div class="field_deg">
        <label>Title</label>
        <input type="text" name="title">
     </div>

     <div class="field_deg">
        <label>Description</label>
        <textarea name="description" ></textarea>
     </div>

     <div class="field_deg">
        <label>Add Image</label>
        <input type="file" name="image">
     </div>

     <div class="field_deg">
        <input type="submit" value="Add Post" class="btn btn-outline-secondary">
     </div>

     </form>

     </div>
      
     
      @include('home.footer')   
   </body>
</html>