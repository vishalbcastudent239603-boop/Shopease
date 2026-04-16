<?php 
session_start(); 
include("includes/db.php"); 
include("includes/header.php"); 
include("functions/functions.php"); 
include("includes/main.php"); 
 
?> 
 
 
<!-- Cover --> 
<main> 
<div class="hero"> 
<a href="shop.php" class="btn1">View all products 
</a> 
</div> 
<!-- Main --> 
<div class="wrapper"> 
<h1>Featured Collection<h1> 
 
</div> 
 
 
 
<div id="content" class="container"><!-- container Starts --> 
 
<div class="row"><!-- row Starts --> 
 
<?php 
getPro(); 
?> 
 
</div><!-- row Ends --> 
 
</div><!-- container Ends --> 
<!-- FOOTER --> 
<footer class="page-footer"></footer>
<div class="footer-nav"> 
<div class="container clearfix"> 
 
<div class="footer-nav col footer-nav   col--info"> 
<div class="footer-nav heading">Information</div> 
<ul class="footer-nav list"> 
<li class="footer-nav item"> 
<a href="#" class="footer-nav link">The brand</a> 
</li> 
<li class="footer-nav item"> 
<a href="#" class="footer-nav link">Local stores</a> 
</li> 
<li class="footer-nav item"> 
<a href="#" class="footer-nav link">Customer service</a> 
</li> 
<li class="footer-nav item"> 
<a href="#" class="footer-nav link">Privacy &amp; cookies</a> 
</li> 
<li class="footer-nav item"> 
<a href="#" class="footer-nav link">Site map</a> 
</li> 
</ul> 
</div> 
 
<div class="footer-nav col footer-nav   col--whybuy"> 
<div class="footer-nav heading">Why buy from us</div> 
<ul class="footer-nav list"> 
<li class="footer-nav item"> 
<a href="#" class="footer-nav link">Shipping &amp; returns</a> 
</li> 
<li class="footer-nav item"> 
<a href="#" class="footer-nav link">Secure shipping</a> 
</li> 
<li class="footer-nav item"> 
<a href="#" class="footer-nav link">Testimonials</a> 
</li> 
<li class="footer-nav item"> 
<a href="#" class="footer-nav link">Award winning</a> 
</li> 
<li class="footer-nav item"> 
<a href="#" class="footer-nav link">Ethical trading</a> 
</li> 
</ul> 
</div>
<div class="footer-nav col footer-nav   col--account"> 
<div class="footer-nav heading">Your account</div> 
<ul class="footer-nav list"> 
<li class="footer-nav item"> 
<a href="#" class="footer-nav link">Sign in</a> 
</li> 
<li class="footer-nav item"> 
<a href="#" class="footer-nav link">Register</a> 
</li> 
<li class="footer-nav item"> 
<a href="#" class="footer-nav link">View cart</a> 
</li> 
<li class="footer-nav item"> 
<a href="#" class="footer-nav link">View your lookbook</a> 
</li> 
<li class="footer-nav item"> 
<a href="#" class="footer-nav link">Track an order</a> 
</li> 
<li class="footer-nav item"> 
<a href="#" class="footer-nav link">Update information</a> 
</li> 
</ul> 
</div> 
 
 
<div class="footer-nav col footer-nav   col--contacts"> 
<div class="footer-nav heading">Contact details</div> 
<address class="address"> 
Head Office: ShopCART<br> 
ArkaJain,Gamharia Jharkhand. 
</address> 
<div class="phone"> 
Telephone: 
<a class="phone number" href="7004877301">7004877301</a> 
</div> 
<div class="email"> 
Email: 
<a href="vikashpanther@gmai.com" class="email addr">vikashpanther@gmai.com</a> 
</div> 
</div> 
 
</div> 
</div>
<div class="banners"> 
<div class="container clearfix"> 
 
<div class="banner-award"> 
<span>Welcome to</span><br> ShopCART 
</div> 
 
<div class="banner-social"> 
<a href="http://www.facebook.com" class="banner-social link"> 
<i class="icon-facebook"></i> 
</a> 
<a href="http://www.twitter.com" class="banner-social link"> 
<i class="icon-twitter"></i> 
</a> 
<a href="http://www.instagram.com" class="banner-social link"> 
<i class="icon-instagram"></i> 
</a> 
<a href="http://www.pinterest.com" class="banner-social link"> 
<i class="icon-pinterest-circled"></i> 
</a> 
</div> 
 
</div> 
</div> 
 
<div class="page-footer subline"> 
<div class="container clearfix"> 
 
<div class="copyright"> 
&copy;<b> 2022 ShopCART </b>&trade; 
</div> 
 
 
 
<div class="designby"> 
<b> Design by Vikash Das</b> 
</div> 
 
</div> 
</div> 
</footer> 
</body> 
 
</html>
