</head> 
 
<body> 
 
<header class="page-header"> 
<!-- topline --> 
<div class="page-header topline"> 
<div class="container clearfix"> 
 
<div class="currency"> 
<a class="currency change" href="customer/my_account.php?my_orders"> 
<?php 
if (!isset($_SESSION['customer_email'])) { 
echo "Welcome :Guest"; 
} else { 
echo "<b>Welcome</b>: " . $_SESSION['customer_email'] . ""; 
} 
?> 
</a> 
</div> 
 
<div class="basket"> 
<a href="cart.php" class="btn btn--basket"> 
<i class="icon-basket"></i> 
<?php items(); ?> items 
</a> 
</div> 
<ul class="login"> 
 
<li class="login item"> 
<?php 
if (!isset($_SESSION['customer_email'])) { 
echo '<a href="customer_register.php" class="login link">Register</a>';  
<div class="logo"> 
<a class="logo link" href="index.php"> 
<img class="logo img" src="images/logo.jpg" alt="Avenue fashion logotype" width="190" height="19"> 
</a> 
</div> 
 
<nav class="main-nav"> 
<ul class="categories"> 
 
<li class="categories item"> 
<a class="categories link" href="mens.php"> 
Mens 
</a> 
</li> 
 
<li class="categories item"> 
<a class="categories link" href="womens.php"> 
Womens 
 
</a> 
 
<li class="categories item"> 
<a class="categories link" href="customer/my_account.php?my_orders"> 
My Account 
<i class="icon-down-open-1"></i> 
</a> 
<div class="dropdown dropdown--lookbook"> 
<div class="clearfix"> 
<li class="dropdown item"> 
<a href="#" class="dropdown   link">View Shopping Cart</a> 
</li> 
</ul> 
</div> 
<div class="dropdown half"> 
<div class="dropdown heading"></div> 
<ul class="dropdown   items"> 
<li class="dropdown   item"> 
<a href="#" class="dropdown   link">Edit Your Account</a> 
</li> 
<li class="dropdown item"> 
<a href="#" class="dropdown   link">Change Password</a> 
</li> 
<li class="dropdown item"> 
<a href="#" class="dropdown link">Delete Account</a> 
</li> 
</ul> 
</div> 
</div> 
</div> 
</li> 
</ul> 
</nav> 
</div> 
</div> 
</header>