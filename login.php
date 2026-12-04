<?php include('header.php');?>
  <div class="form-container">
    <h2>Login Here</h2>
   
<form action="login_process.php" method="post" >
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
</div>
<div class="input-row">
    <input type="checkbox" name="remember" id="remember" checked value="yes">
    <label for="remember">Remember me: </label>
</div>


    <button type="submit" class="register-btn" name="ulogin" value="yes">Login</button>
</form>
<footer><p class="login-link">Not a member? <a href="signup.php">Create Account here</a></p></footer>
</div>
<div>&nbsp;</div>
<?php include('footer.php');?>