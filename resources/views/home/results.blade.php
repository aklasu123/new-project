<!DOCTYPE html>
<html lang="en">
   <head>
      <!-- basic -->

    <base href="/public">

     @include('home.homecss')

   </head>
   <body>
   @include('home.nav')  
      <!-- header section start -->
      <div class="header_section">
       @include('home.carousel')
       
      </div>
     <div class="container text-center">
            <h1>search results:{{$query}}</h1>
        </div>
        <div class="row text-black">
        @if($post->count() > 0)
        @foreach($post as $post)
   <div  class="col-md-4">
	  <div class="text-black"><img style="margin-bottom: 20px; height: 200px; width= 350px;" src="/postimage/{{$post->image}}" class="services_img"></div>
	  <h4 >{{$post->title}}</h4>
	  <div class="btn_main text-black"><a href="{{url('post_details',$post->id)}}">READ MORE</a></div>
   </div>
   
  @endforeach 
     
      @else
     <h1 class="text-center">
       NO RESULTS FOUND
     </h1>
     
      @endif
      @include('home.footer')   
   </body>
</html>