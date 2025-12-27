<?php
session_start();
include "db_connect.php";

$user_id = $_SESSION['user_id'];
$result = mysqli_query($conn,
 "SELECT * FROM appointments WHERE user_id='$user_id'");
?>
<!DOCTYPE html>
<html>
<head>
<title>My Appointments</title>
<style>
table{width:80%;margin:auto;border-collapse:collapse}
th,td{border:1px solid #ccc;padding:10px;text-align:center}
th{background:#ff69b4;color:white}
</style>
</head>
<body>

<h2 align="center">My Appointments</h2>
<table>
<tr>
<th>Service</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?= $row['service_name'] ?></td>
<td><?= $row['appointment_date'] ?></td>
<td><?= $row['appointment_time'] ?></td>
<td><?= $row['status'] ?></td>
</tr>
<?php } ?>

</table>
</body>
</html>
