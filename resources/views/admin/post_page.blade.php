<!DOCTYPE html>
<html>
  <head> 
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @include('admin.admincss')

    <style>

        .page_title{
            font-size: 30px;
            font-weight: bold;
            text-align: center;
            padding: 30px;
            color: black;
        }

        .div_center{
           text-align: center;
           padding: 30px; 
        }

        label{
            display: inline-block;
            width: 200px;
        }
    </style>
  </head>
  <body>
  
  @include('admin.sidebar')


  
      <!-- Sidebar Navigation-->
   @include('admin.header')
      <!-- Sidebar Navigation end-->

      <div class="page-content ">

        @if(session()->has('message'))

        <div class="alert alert-success">

        <button type="button" class="close" data-dismiss="alert" aria-hideen="true">x</button>

        {{session()->get('message')}}

        </div>
        @endif

      <h1 class="page_title">Add Post</h1>

      <div>

      <form action="{{url('add_post')}}" method="POST" enctype="multipart/form-data">

      @csrf

      <div class="div_center">

      <label>Post Title</label>

    
      <input type="text" name="title">

      </div>

      <div class="div_center">

      <label>Post Description</label>

      <textarea name="description" ></textarea>

      </div>

      <div class="div_center">

      <label>Add Image</label>

      <input type="file" name="image">

      </div>

      <div class="div_center">

      

      <input type="submit" class="btn btn-primary">

      </div>


      </form>

      </div>

      </div>

       @include('admin.footer')

  </body>
</html>