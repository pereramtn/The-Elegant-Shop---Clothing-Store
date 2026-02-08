<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <title>welcome to our site</title>
    <!-- Bootstrap -->
	<link href="css/bootstrap-4.4.1.css" rel="stylesheet">
	<link href="style.css" rel="stylesheet" type="text/css">
  <!--The following script tag downloads a font from the Adobe Edge Web Fonts server for use within the web page. We recommend that you do not modify it.--><script>var __adobewebfontsappname__="dreamweaver"</script><script src="http://use.edgefonts.net/alfa-slab-one:n4:default;berkshire-swash:n4:default;aladin:n4:default;averia-gruesa-libre:n4:default;almendra-sc:n4:default.js" type="text/javascript"></script>
</head>
  <body>
  <div class="container-fluid">
    <div class="container"><div><br>
     &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
		<a href="Signup.html"><button type="button" class="btn btn-dark">Sign Up</button></a>&nbsp; 
		<a href="Login.html"><button type="button" class="btn btn-dark">&nbsp;Log In</button></a>
		<?php 
error_reporting(E_ALL);
ini_set('display_errors', 'on');
session_start(); 
		if(isset($_SESSION['username'])){
			echo "<h2> Welcome, ".$_SESSION['username']."!</h2>";
			echo '<a href="login/logout.php"><button type="button" class="btn btn-dark">&nbsp;Log Out</button></a>';
}
		
 ?>
    </div>
      <nav class="navbar navbar-expand-lg navbar-light bg-light"><div> &nbsp; &nbsp; &nbsp;<img src="images/logo.jpg" width="120" height="106" class="rounded-circle">&nbsp; &nbsp; </div>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent1" aria-controls="navbarSupportedContent1" aria-expanded="false" aria-label="Toggle navigation"> <span class="navbar-toggler-icon"></span> </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent1">
          <ul class="navbar-nav mr-auto">
            <li class="nav-item active"> <a class="nav-link" href="TheElegant.html">Home <span class="sr-only">(current)</span></a> </li> &nbsp; 
			<li class="nav-item"> <a class="nav-link" href="catergories.html">Categories&nbsp;</a></li>&nbsp;  
            <li class="nav-item"> <a class="nav-link" href="Aboutus.html">About Us&nbsp;</a> </li>&nbsp;
            <li class="nav-item"> <a class="nav-link" href="services.html">Services&nbsp;</a></li>&nbsp;
            
            <li class="nav-item"> <a class="nav-link" href="contact.html">Contact&nbsp;</a></li>
          </ul>
			
</div>
      </nav><br>
      <div id="carouselExampleIndicators1" class="carousel slide" data-ride="carousel" style="">
        <ol class="carousel-indicators">
          <li data-target="#carouselExampleIndicators1" data-slide-to="0" class="active"></li>
          <li data-target="#carouselExampleIndicators1" data-slide-to="1"></li>
          <li data-target="#carouselExampleIndicators1" data-slide-to="2"></li>
        </ol>
        <div class="carousel-inner" role="listbox">
          <div class="carousel-item active"> <img class="d-block mx-auto rounded" src="images/carousel 1.jpg" alt="First slide">
<div class="carousel-caption">
            <h2>Mega Sale</h2>
              <p>Buy one get one free</p>
            </div>
          </div>
          <div class="carousel-item"> <img src="images/carousel 2.jpg" alt="Second slide" class="d-block mx-auto rounded">
            <div class="carousel-caption">
               <h2>Today Special</h2>
              <p>Up to 50% offers</p>
            </div>
          </div>
          <div class="carousel-item"> <img class="d-block mx-auto rounded" src="images/carousel 3.jpg" alt="Third slide">
             <div class="carousel-caption">
               <h2>20% off</h2>
              <p>Weekend Special</p>
            </div>
          </div>
 </div>
        <a class="carousel-control-prev" href="#carouselExampleIndicators1" role="button" data-slide="prev"> <span class="carousel-control-prev-icon" aria-hidden="true"></span> <span class="sr-only">Previous</span> </a> <a class="carousel-control-next" href="#carouselExampleIndicators1" role="button" data-slide="next"> <span class="carousel-control-next-icon" aria-hidden="true"></span> <span class="sr-only">Next</span> </a> </div>
    
      <br><br>
      <blockquote>
         <h1><font color="#14BBBC">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Welcome to our collection...!&nbsp;</font></h1>
        <br>
		  <h4 class="text-center text-uppercase"><font color=""> &nbsp;~~Shop By Category~~.</font></h4>
      </blockquote>
		<br><br>
<div class="row">
      <div class="col-lg-4">
          <div class="card col-md-4 col-lg-12"><br> <img class="card-img-top" src="images/fe01d9a2b344f2cdf19795436ac07cfa.jpg" alt="Card image cap">
            <div class="card-body">
              <h2 class="card-title text-left"><strong>&nbsp; &nbsp; T- SHIRTS</strong></h2><br>
<blockquote><h4>
	<ul type="disc">
	<li>Adidas</li>
	<li>American Giant</li>
	<li>Allen Solly</li>
	<li>Armani</li></ul>
             </h4> </blockquote>
<p class="card-text text-center">&nbsp;</p>
<a href="pasindu web/Tshirts.html" class="btn btn-primary">Shop Now&nbsp;</a> </div>
          </div>
        </div>
        <div class="col-lg-4"><br><br><br>
          <div class="card col-md-4 col-lg-12"> <br><img class="card-img-top" src="images/shoes.jpg" alt="Card image cap">
            <div class="card-body">
              <h2 class="card-title"><strong> &nbsp; &nbsp; &nbsp; &nbsp;SHOES&nbsp;</strong></h2><br>
				<blockquote><h4>
	<ul type="disc">
	<li>NIKE</li>
	<li>ADIDAS</li>
	<li>PUMA</li>
	<li>JORDAN</li></ul>
             </h4> </blockquote>
              <br>
<p> <a href="shoes.html" class="btn btn-primary">Shop Now&nbsp;</a></p>
              <p>&nbsp;</p>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="card col-md-4 col-lg-12"> <br><img class="card-img-top" src="images/frocks.jpg" alt="Card image cap">
            <div class="card-body">
              <h2 class="card-title"><strong> &nbsp; &nbsp; &nbsp; FROCKS&nbsp;</strong></h2><br>
				<blockquote><h4>
	<ul type="disc">
	<li>Prada</li>
	<li>Burberry</li>
	<li>GAP</li>
	<li>Valentino</li></ul>
             </h4> </blockquote>
              <br>
              
<a href="frocks.html" class="btn btn-primary">Show Now&nbsp;</a> </div>
          </div>
        </div>
      </div>
	  <br>
		<br>
<br>
		<br>
        <div class="row">
          <div class="col-lg-3">
           <center> <a href="WEB MODULE MY PART PROMOTIONS.HTML"><button type="button" class="btn btn-dark"><img src="images/promotions.jpg" alt="promotions" width="140" height="120" class="rounded"> <h5>Promotions</h5>
			   </a>  </button><br><br>
			  10% Up To 50% discounts for selected items</center>
          </div>
          <div class="col-lg-3"><center><a href="today special.html">
            <button type="button" class="btn btn-info"><a href="today special.html"><img src="IMG-5673.jpg" width="140" height="120" class="rounded"><h5>Today Special</h5></a></button><br><br>up to 50% discounts for selected items only today
			  Hurry Up...!</center>
          </div>
          <div class="col-lg-3"><center><a href="freedelivery.html"><button type="button" class="btn btn-dark"><img src="images/free delivery.jpg" alt="promotions" width="140" height="120" class="rounded"> <h5>Free Delivery</h5></a></button><br><br>No minimum spend. 
			 Limited time offer..</center></div>
          <div class="col-lg-3"><center><a href="vouchers.html"><button type="button" class="btn btn-info"><a href="vouchers.html"><img src="IMG-5671.jpg" width="145" height="125" class="rounded"><h5>Vouchers</h5></a></button><br><br>Rs.500 to Rs.5000 Gift vouchers available here.</center></div>
        </div><br><br>
        <footer>
          <div class="row">
            <div class="col-lg-6"><br>
              <h3>&nbsp;<img src="images/logo.jpg" width="80" height="80" class="rounded-circle"><font color="black" >&nbsp; The Elegant Collection</font></h3>
            </div>
            <div class="col-lg-6">
              <h6>&nbsp;</h6>
              <h6>&nbsp;</h6>
              <h6>© 2023 TheElegant.All Rights Reserved</h6>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-4">
              <center>
                <b>COMMUNITY</b><br>
                Blog<br>
                Community<br>
                Ideas<br>
                developers
              </center>
            </div>
            <div class="col-lg-4">
              <center>
                <b>COMPANY</b><br>
                About Us<br>
                Team<br>
                Where to buy<br>
                Media<br>
                contact
              </center>
            </div>
            <div class="col-lg-4">
              <center>
                <b>USEFUL LINKS</b><br>
                Warranty<br>
                Teams of use<br>
                Privacy policy<br>
                developers
              </center>
            </div>
          </div>
        </footer>
    </div>
  </div>
  	<!-- body code goes here -->


	<!-- jQuery (necessary for Bootstrap's JavaScript plugins) --> 
	<!-- Include all compiled plugins (below), or include individual files as needed -->
  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap-4.4.1.js"></script>
</body>
</html>
