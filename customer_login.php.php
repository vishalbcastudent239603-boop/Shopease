<div class="box"> 
<!-- box Starts --> 
<div class="box-header"> 
<!-- box-header Starts --> 
<center> 
<h1>Login</h1> 
<p class="lead">Already our Customer</p> 
</center> 
<p class="text-muted"> 
Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Vestibulum 
tortor quam, feugiat vitae, ultricies eget, tempor sit amet, ante. Donec eu libero sit amet quam egestas semper. 
Aenean ultricies mi vitae est. Mauris placerat eleifend leo. 
 
</p> 
</div><!-- box-header Ends --> 
<form action="checkout.php" method="post"> 
<!--form Starts --> 
<div class="form-group"> 
<!-- form-group Starts --> 
<label>Email</label> 
<input type="text" class="form-control" name="c_email" required> 
</div><!-- form-group Ends --> 
<div class="form-group"> 
<!-- form-group Starts --> 
<label>Password</label> 
<input type="password" class="form-control" name="c_pass" required> 
<h4 align="center"> 
<a href="forgot_pass.php"> Forgot Password </a> 
</h4> 
</div><!-- form-group Ends --> 
<div class="text-center"> 
<!-- text-center Starts --> 
<button name="login" value="Login" class="btn btn-primary"> 
 
<i class="fa fa-sign-in"></i> Log in 
</button> 
</div><!-- text-center Ends --> 
</form> 
<!--form Ends --> 
<center> 
<!-- center Starts --> 
<a href="customer_register.php"> 
 
<h3>New ? Register Here</h3> 
</a> 
</center><!-- center Ends --> 
</div><!-- box Ends --> 
<?php 
 
if (isset($_POST['login'])) { 
$customer_email = $_POST['c_email']; 
$customer_pass = $_POST['c_pass']; 
$select_customer = "select * from customers where customer_email='$customer_email' AND 
customer_pass='$customer_pass'";
$run_customer = mysqli_query($con, $select_customer); 
 
$get_ip = getRealUserIp(); 
 
$check_customer = mysqli_num_rows($run_customer); 
 
$select_cart = "select * from cart where ip_add='$get_ip'"; 
 
$run_cart = mysqli_query($con, $select_cart); 
 
$check_cart = mysqli_num_rows($run_cart); 
if ($check_customer == 0) { 
 
echo "<script>alert('password or email is wrong')</script>"; 
exit(); 
} 
 
if ($check_customer == 1 and $check_cart == 0) { 
 
$_SESSION['customer_email'] = $customer_email; 
echo "<script>alert('You are Logged In')</script>"; 
echo "<script>window.open('customer/my_account.php?my_orders','_self')</script>"; 
} else { 
 
$_SESSION['customer_email'] = $customer_email; 
echo "<script>alert('You are Logged In')</script>"; 
echo "<script>window.open('checkout.php','_self')</script>"; 
} 
} 
?> 
 
change_pass.php 
 
<h1 align="center">Change Password </h1> 
<form action="" method="post"> 
<!-- form Starts --> 
<div class="form-group"> 
<!-- form-group Starts --> 
 
<label>Enter Your Current Password</label> 
<input type="text" name="old_pass" class="form-control" required> 
</div><!-- form-group Ends --> 
 
<div class="form-group"> 
<!-- form-group Starts --> 
<label>Enter Your New Password</label> 
<input type="text" name="new_pass" class="form-control" required> 
</div><!-- form-group Ends --> 
<div class="form-group"> 
<!-- form-group Starts --> 
<label>Enter Your New Password Again</label> 
<input type="text" name="new_pass_again" class="form-control" required> 
</div><!-- form-group Ends --> 
 
<div class="text-center"> 
<!-- text-center Starts --> 
<button type="submit" name="submit" class="btn btn-primary"> 
 
<i class="fa fa-user-md"> </i> Change Password 
</button> 
 
</div><!-- text-center Ends --> 
</form><!-- form Ends --> 
<?php 
if (isset($_POST['submit'])) { 
 
$c_email = $_SESSION['customer_email']; 
$old_pass = $_POST['old_pass']; 
 
$new_pass = $_POST['new_pass']; $new_pass_again = $_POST['new_pass_again']; 
 
$sel_old_pass = "select * from customers where customer_pass='$old_pass'"; 
 
$run_old_pass = mysqli_query($con, $sel_old_pass); 
$check_old_pass = mysqli_num_rows($run_old_pass); 
 
if ($check_old_pass == 0) { 
echo "<script>alert('Your Current Password is not valid try again')</script>"; 
exit(); } 
if ($new_pass != $new_pass_again) { 
 
echo "<script>alert('Your New Password dose not match')</script>"; 
exit(); 
} 
 
$update_pass = "update customers set customer_pass='$new_pass' where 
customer_email='$c_email'"; 
 
$run_pass = mysqli_query($con, $update_pass); 
if ($run_pass) { 
echo "<script>alert('your Password Has been Changed Successfully')</script>"; 
echo "<script>window.open('my_account.php?my_orders','_self')</script>"; 
} 
} 
 
?>