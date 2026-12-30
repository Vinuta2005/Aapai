<?php

include "config.php";

$id = $_GET['id'];

mysqli_query($conn,
"UPDATE bookings
SET payment_status='Paid'
WHERE id='$id'");

echo "
<script>
alert('Demo Payment Successful');
window.location.href='../pages/my_bookings.php';
</script>
";

?>