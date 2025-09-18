<!doctype html>
<html lang="en">
  <head>
   @include('home.homecss')
   <style>
    h1 {
    text-align: center;
    text-decoration-line: underline;
  text-decoration-style: solid
}

   </style>
  </head>
  <body>
    <!-- Nav bar -->
    @include('home.nav')

    <!-- Carousel -->
    @include('home.carousel')
    <div class="container">
    <h1>
     BLOG PAGE   
    </h1>
    @include('home.blog')
    <!-- Footer -->
   @include('home.footer')

  </body>
</html>