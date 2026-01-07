<?php
include '../server/db_connection.php';

if (isset($_POST['signup_btn'])) {
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $id = "";

    $register = $pdo->prepare("INSERT INTO gram_db VALUES(?,?,?,?,?, NOW())");
    $register->bindparam(1, $id);
    $register->bindparam(2, $fullname);
    $register->bindparam(3, $username);
    $register->bindparam(4, $email);
    $register->bindparam(5, $password);
    $exc = $register->execute();


    if ($exc) {
        echo "saved Successfully";
    } else {
        echo "Oops! an error occured";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>registration form</title>

	<!-- font Awesome for icons -->
	 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">

	 <!-- your project css files -->
	 <link rel="stylesheet" href="../asset/css/style.css">
	 <link rel="stylesheet" href="../asset/css/css/style.css">
</head>
 <body>
	 <div class="login_container">
			<form action="" method="post">	
					
				<div class="login_box">
						<div class="logo">
						   <img src="../asset/image/instaglogo.jpg" alt="instaglogo.jpg">
						</div>	
						<p>sign up to see photes and videos from your friends.</p>
						
						<button type="submit" class="face_btn">Log in with facebook</button>
						
						<div class="space">
							<div class="then"><hr></div>
							<div>OR</div>
							<div class="then"><hr></div>
						</div>
						<div class="user">
							<input type="username" name="username" placeholder="Username" required>
						</div>
						<div class="ful">
							<input type="text" name="fullname" placeholder="Full Name" required>
						</div>
						<div class="mnoe">
							<input type="email" name="email" placeholder="Email" required>
						</div>
						<div class="pwd">
							<input type="password" name="password" placeholder="Password" required>
						</div>
						<p class="info-txt">
						  People who use our service may have uploaded your contact information to Instagram <a href="#">Learn More</a>.
						</p>
						<p class="terms-txt">
						   By signing up, you agree to our <a href="#">Terms privacy policy</a>,and <a href="#">cookies policy.
						</p>
						<button type="submit" class="signup_btn" name="signup_btn">sign up</button>
					</div>
						<p class="frik">
							Have an account? <a href="login.html">Log in</a>
						</p>
						<p class="info-text">
						  Get the app.
						</p>
					<div class="alogo">
						<img src="../asset/image/googleplaylogo.jpg" alt="googleplaylogo">
						<img src="../asset/image/microsoftlogo.jpg" alt="microsoftlogo">
					</div>
              </div>
           </form>
      </div>
 </body>
</html>