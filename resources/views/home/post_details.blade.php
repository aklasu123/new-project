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
     
      <div style="" class=" container">
                     <div><img style="margin: auto;padding: 30px;height: 800px;"  src="/postimage/{{$post->image}}" class="services_img"></div>
                     <h2><b>{{$post->title}}</b></h2>
                     <div>{!! $post->description !!}</div>
                     <p>Post by <b>{{$post->name}}</b>  </p>
                     
                  </div>
      
     
     
      @include('home.footer')   
   </body>
</html>