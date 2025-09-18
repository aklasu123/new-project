<!DOCTYPE html>
<html>
  <head> 
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    @include('admin.admincss')


    <style>

        .title_deg{
            font-size: 30px;
            font-weight: bold;
            color: black;
            padding: 30px;
            text-align: center;
        }
       
        .table_deg{
            border: 1px solid white;
            width: 80%;
            text-align: center;
            margin-left: 70px;
        }

        .th_deg{
            background-color: skyblue;
        }

        .img_deg{
            height: 100px;
            width: 150px;
            padding: 10px;
        }
    </style>
  </head>
  <body>
   
     @include('admin.sidebar')

    
      <!-- Sidebar Navigation-->

      @include('admin.header')

      <!-- Sidebar Navigation end-->

      <div class="page-content container-fluid d-flex align-items-stretch">
      

      @if(session()->has('message'))

        <div class="alert alert-danger">

        <button type="button" class="close" data-dismiss="alert" aria-hideen="true">x</button>

        {{session()->get('message')}}

        </div>
        @endif

      <h1 class="title_deg">All Post</h1>

      <table class="table_deg">

       <tr class=th_deg>

       <th>Post title</th>

       <th>Description</th>

       <th>Post by</th>

       <th>Post status</th>

       <th>UserType</th>

       <th>Image</th>

       <th>Delete</th>

       <th>Edit</th>

       </tr>

       @foreach($post as $post)
       <tr>
        <td>{{$post->title}}</td>

        <td>{{!! $post->description !!}}</td>

        <td>{{$post->name}}</td>

        <td>{{$post->post_status}}</td>

        <td>{{$post->usertype}}</td>

        <td>

        <img  class="img_deg" src="postimage/{{$post->image}}">
        </td>

        <td> 
        <a href="{{url('del_post',$post->id)}}"class="btn btn-danger" onclick="confirmation(event)">
            Delete</a>
        </td>

        <td>

        <a href="{{url('edit_page',$post->id)}}" class="btn btn-success">Edit</a>

        </td>
       </tr>



       @endforeach
      </table>

       </div>

        
   
    

    <script type="text/javascript">

      function confirmation(ev){

        ev.preventDefault();
        var urlToRedirect=ev.currentTarget.getAttribute('href');

        console.log(urlToRedirect);
        swal({

            title:"Are you Sure to Delete this?",

            text:"You won't be able to revert this delete",

            icon:"warning",

            button:true,

            dangerMode:true,
        })

        .then((willCancel)=>{
         
            if(willCancel){
                window.location.href=urlToRedirect;
            }
         


    </script>
    @include('admin.footer')
</body>
 </html>