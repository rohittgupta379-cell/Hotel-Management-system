<!DOCTYPE html>
<html lang="en">
   <head>
    @include('home.css')
   </head>
   <!-- body -->
   <body class="main-layout">
      <!-- loader  -->
      <div class="loader_bg">
         <div class="loader"><img src="images/loading.gif" alt="#"/></div>
      </div>
      <!-- end loader -->
      <!-- header -->
      <header>
         <!-- header inner -->
        @include('home.header')
      </header>
      <!-- end header inner -->
      <!-- end header -->
      <!-- banner -->
     
      <!-- end banner -->
      <!-- about -->
      @include('home.about')
      <!-- end about -->
      
     @include('home.footer')
   </body>
</html>