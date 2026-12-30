<?php
session_start();
include "config.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $email = mysqli_real_escape_string($conn,$_POST['email']);

    $password = mysqli_real_escape_string($conn,$_POST['password']);

    $sql = "SELECT * FROM users WHERE email='$email'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

        if(password_verify($password,$row['password'])){

            $_SESSION['user_id'] = $row['id'];

            $_SESSION['user_name'] = $row['name'];

            $_SESSION['user_email'] = $row['email'];

            echo "
            <script>
            alert('Login Successful');
            window.location.href='../index.php';
            </script>
            ";

        } else {

            echo "
            <script>
            alert('Wrong Password');
            window.location.href='../pages/login.php';
            </script>
            ";
        }

    } else {

        echo "
        <script>
        alert('Email Not Found');
        window.location.href='../pages/login.php';
        </script>
        ";
    }
}
?>