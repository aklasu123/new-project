<div class="row text-black">
@empty($post)
<h1>WELCOME TO USER'S PAGE</h1>
@else


@foreach($post as $post)
   <div  class="col-md-4">
	  <div class="text-black"><img style="margin-bottom: 20px; height: 200px; width= 350px;" src="/postimage/{{$post->image}}" class="services_img"></div>
	  <h4 >{{$post->title}}</h4>
	  <div class="btn_main text-black"><a href="{{url('post_details',$post->id)}}">READ MORE</a></div>
   </div>
   
  @endforeach 

  @endempty

</div>