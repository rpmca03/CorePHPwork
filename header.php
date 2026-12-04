<?php
include('inc/connect.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?? 'Home' ?>Registration Form</title>
  <link rel="stylesheet" href="style.css">
  <script>
    // Show password 
    function toggleVisibility() {
    const passwordInput = document.getElementById("psw");
    // Switch between 'password' (masked) and 'text' (visible)
    passwordInput.type = (passwordInput.type === "password") ? "text" : "password";
    }

    function toggleRvisibility(){
    const passwordInput = document.getElementById("repeat-psw");
    // Switch between 'password' (masked) and 'text' (visible)
    passwordInput.type = (passwordInput.type === "password") ? "text" : "password";
    }
    //End show password
</script>
</head>
<body>
    <main>
<?php //flash() ?>