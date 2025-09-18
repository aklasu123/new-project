<!DOCTYPE html>
<html>
  <head>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <base href="/public">
  
    @include('admin.admincss')
   <style>

.page_title{
    font-size: 30px;
    font-weight: bold;
    text-align: center;
    padding: 30px;
    color: white;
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
<div id="content">


<h1 class="page_title">Update Post</h1>


<form action="{{url('update_post',$post->id)}}" method="POST" enctype="multipart/form-data">

@csrf

<div class="div_center">

<label>Post Title</label>

<input type="text" name="title" value="{{$post->title}}">

</div>

<div class="div_center">

<label>Post Description</label>

<textarea name="description" >{{$post->description}}</textarea>

</div>


<div class="div_center">

<label for="">Old image</label>

<img style="margin:auto;" height="100px" width="150px" src="/postimage/{{$post->image}}" >

</div>

<div class="div_center">

<label>Update Old Image</label>

<input type="file" name="image">

</div>

<div class="div_center">

<input type="submit" class="btn btn-primary">


</div>


</form>

</div>



        @include('admin.footer')
</div>
        </body>
        </html>