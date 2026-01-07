<?php require '../server/login_action.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	 <meta charset="UTF-8">
	 <meta name="viewport" content="width=device-width, initial-scale=1.0">
	 <title>instagram login</title>

	 <!-- font Awesome for icons -->
	 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">

	 <!-- your project css file-->
	  <link rel="stylesheet" href="../asset/css/css/style.css">
</head>
<body>
     <div class="login_container">
	     <form action="../server/login_action.php" method="post">	
		      <div class="login_box">
				  <div class="logo">
					  <a href="#"><img src="asset/image/instaglogo.jpg" alt="instaglogo.jpg"></a>
                   </div>
				  <div class="nue">
					   <input type="text" name="phone" placeholder="Phone number,username or email" required>
				   </div>
				   <div class="pwd">
					    <input type="password" name="password" placeholder="Password" required>
				    </div>
				    <button type="submit" class="login_btn">Log in</button>
				    <div class="space"></div>
				    <div class="or">
					    <hr><span>OR</span><hr>
				    </div>
				   <div class="fac">
					    <a href="#"><img src="../asset/image/facebooklogo.jpg" alt="facebooklogo.jpg"></a>  Log in with Facebook</a>
				    </div>
				    <div class="fpd">
					    <a href="#">forgot password?</a>
                    </div>

				    <p class="or">OR</p>
					<a href="#">Log in with facebook</a>
					<p><a href="#">Forgot Password?</a>

				    <p>Don't have an account? <a href="signup.php">sign up</a></p>
					<div class="app">
						<img src="../asset/image/googleplaylogo.jpg" alt="googleplaylogo">
					    <img src="..asset/image/microsoftlogo.jpg" alt="microsoftlogo">
                    </div>
			  		</div>
               </div>
          </form>
     </div>
 </body>
</html>