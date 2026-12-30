<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_name'])){
    exit();
}

$user_name = $_SESSION['user_name'];

$house =
mysqli_real_escape_string(
$conn,
$_POST['house']
);

$landmark =
mysqli_real_escape_string(
$conn,
$_POST['landmark']
);

$city =
mysqli_real_escape_string(
$conn,
$_POST['city']
);

$pincode =
mysqli_real_escape_string(
$conn,
$_POST['pincode']
);

$full_address =
mysqli_real_escape_string(
$conn,
$_POST['full_address']
);

/* UPDATE USER ADDRESS */

mysqli_query(

$conn,

"UPDATE users SET

house='$house',
landmark='$landmark',
city='$city',
pincode='$pincode',
full_address='$full_address'

WHERE name='$user_name'"

);

echo "success";
?>