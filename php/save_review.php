<?php
include "config.php";

if($_POST){

$id = $_POST['booking_id'];
$service = $_POST['service_rating'];
$worker = $_POST['worker_rating'];
$review = $_POST['review'];

mysqli_query($conn,
"UPDATE bookings
SET
service_rating='$service',
worker_rating='$worker',
review='$review'
WHERE id='$id'");

echo "
<script>
alert('Review Submitted');
window.history.back();
</script>
";

}
?>