<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo $ureg = $_POST['ureg'];
    echo $fname = $_POST['fname'];
    echo $lname = $_POST['lname'];
    echo $usex = $_POST['usex'];
    echo $uage = $_POST['uage'];
    echo $uemail = $_POST['uemail'];
    echo $username = $_POST['username'];
    echo $psw = $_POST['psw'];
    echo $repeatpsw = $_POST['repeat-psw'];
    echo $remember = $_POST['remember'];
    echo $agree = $_POST['agree'];
}

?>