<?php
include "config.php";

if($_POST){

$id = $_POST['booking_id'];

mysqli_query($conn,
"UPDATE bookings
SET status='Completed',
booking_status='Completed'
WHERE id='$id'");

echo "
<script>
alert('Work Confirmed Successfully');
window.history.back();
</script>
";

}
?>