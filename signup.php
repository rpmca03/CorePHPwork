<?php include('header.php');?>
  <div class="form-container">
    <h2>Create Account</h2>
    <p class="subtitle">Join us today! It only takes a minute.</p>

<form action="signup_process.php" method="post" >
<div class="input-group">
     <label for="fname">First Name :</label> 
     <input type="text" name="fname" placeholder="First Name" id="fname" required>
</div>
<div class="input-group">
    <label for="lname">Last Name  : </label>
    <input type="text" name="lname" placeholder="Last Name" id="lname" >
</div>
<div class="input-group">    
   <label for="usex"> Gender     : </label>
    <label class="custom-radio">
        <input type="radio" name="usex" value="male" id="usex" checked> Male</label>
    <label class="custom-radio">
        <input type="radio" name="usex" value="Female" id="usex"> Female</label>
    <label class="custom-radio">
        <input type="radio" name="usex" value="Other" id="usex"> Other</label>
</div>
<div class="input-group">
    <label for="uage">Age        : </label>
        <input type="number" name="uage" id="uage" placeholder="Enter age numeric"  min="5" max="150">
</div>
<div class="input-group">
    <label for="uemail">Email      :</label> 
        <input type="email" name="uemail" placeholder="Your Email" id="uemail" required>
</div>
<div class="input-group">
    <label for="username">Username   :</label>
    <input type="text" name="username" placeholder="Your Username" id="username" required>
</div>
<div class="input-row">
<div class="input-group">
    <label for="password">Password   :</label>
        <input type="password" placeholder="Enter Password" id="psw" name="psw" required>
          <!-- Checkbox to toggle visibility -->
   <div class="term">
          <input type="checkbox" id="togglePassword" onclick="toggleVisibility()">
    <label for="togglePassword">Show Password</label>
</div>
</div>
<div class="input-group">
    <label for="repeat-psw">Repeat Password:</label>
    <input type="password" placeholder="Repeat Password" id="repeat-psw" name="repeat-psw" required>
  <div class="term">
          <input type="checkbox" id="toggleRpassword" onclick="toggleRvisibility()">
    <label for="toggleRpassword">Show Repeat Password</label>
</div>
</div>
</div>
<div class="term">
    <input type="checkbox" name="agree" id="agree" value="yes" checked/> <label for="agree">I agree with the <a href="#" title="term of services">term of services</a></label>
</div>
    <button type="submit" class="register-btn" name="ureg" value="yes">Register</button>
</form>
<footer><p class="login-link">Already a member? <a href="login.php">Login here</a></p></footer>
</div>
<div>&nbsp;</div>
<?php include('footer.php');?>