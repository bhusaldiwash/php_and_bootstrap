<!-- full name
email 
passoword 
confirm password 
register 
already have an account? login  -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>register</title>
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
   <div  class="col-3 ">
    <h1 class="text-center"> Register</h1>
     <label for="firstname">firstname:</label>

    <input type="text" name="firstname" class="form-control"><br>
    <label for="lastname">lastname:</label>

    <input type="text"  name="lastname"  class="form-control"><br>

    <label for="email">Email:</label>
    <input type="email" name="email" id=""  class="form-control"><br>

    <label for="password">Password:</label>
    <input type="password" name="password" id=""  class="form-control"><br>
    
    <label for="confirm-password">Confirm password</label>
    <input type="password" name="confirm-password" id=""  class="form-control"><br>

    <input type="submit" value="Register" class=" btn btn-primary"><br><br>

    already have an account?<br>

    <a href="login.php">Login</a>
   </div>

  <script src="assets/js/bootstrap.js"></script>

</body>
</html>