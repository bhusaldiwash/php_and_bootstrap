<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/bootstrap.css">

</head>
<body  >
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container">
    <a class="navbar-brand" href="#">Navbar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
         <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">blog</a>
        </li>
         <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">About US</a>
        </li>
          <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">contact US</a>
        </li>
        
      </ul>
      
        <a href="#"class="btn btn-success me-2">register</a>
        <a href="#" class="btn btn-primary">login</a>
      
    </div>
  </div>
</nav>
   <div class="col-3 border" >
     <h1>Login page </h1>
     <form action="post">
         
       <label for="email">Email</label>
         <input type="email" class="form-control" name="email" > <br><br>

        <label for="password">Password</label>
         <input type="password" class="form-control" name="password" ><br><br>
         <a href="#">Forget Password?</a> <br>

        
     
        <input type="submit" value="Login" class=" btn btn-primary">
         <p class="text-center mt-4"> Don't have an account?  <a href="register.php"> Register</a> </p>
        <br>
    </form>
</div>
  <script src="assets/js/bootstrap.js"></script>
</body>
</html>