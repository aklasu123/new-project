<!DOCTYPE html>
<html lang="en">
   <head>
      
   <style>

    .post_deg{
      padding: 30px;
      text-align: center;
      background-color: black;
    }

    .title_deg{
        font-size: 30px;
        font-weight: bold;
        padding: 15px;
        color: white;
    }

    .des_deg{
        font-size: 18px;
        font-weight: bold;
        padding: 15px;
        color: white;
    }

    .img_deg{
        height: 200px;
        width: 300px;
        padding: 30px;
        margin: auto;
    }

   </style>

     @include('home.homecss')

     

   </head>
   <body>
      <!-- header section start -->
      <div class="header_section">
       @include('home.carousel')

       

       @foreach($data as $data)

       <div class="post_deg">
        <img class="img_deg" src="/postimage/{{$data->image}}">
        <h4 class="title_deg">{{$data->title}}</h4>
        <p class="des_deg">{{$data->description}}</p>

    <a onclick="return confirm('Are you sure to delete this?')" href="{{url('delete',$data->id)}}" class="btn btn-danger">Delete</a>

    <a href="{{url('update_page',$data->id)}}}" class="btn btn-primary">Update</a>

       </div>

       

       @endforeach
</div>

      @include('home.footer')   
   </body>
</html>