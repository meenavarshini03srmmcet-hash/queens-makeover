<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}

$appointments = mysqli_query($conn,
    "SELECT * FROM appointments ORDER BY created_at DESC"
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard | Queens Makeover</title>
    <style>
        body { font-family: Arial; background:#f9f9f9; }
        .header {
            background:#6a1b9a;
            color:white;
            padding:15px;
        }
        table {
            width:95%;
            margin:20px auto;
            border-collapse: collapse;
            background:white;
        }
        th, td {
            padding:10px;
            border:1px solid #ccc;
            text-align:center;
        }
        th { background:#ff69b4; color:white; }
        select { padding:5px; }
        button {
            padding:5px 10px;
            background:#6a1b9a;
            color:white;
            border:none;
            cursor:pointer;
        }
        .logout {
            float:right;
            color:white;
            text-decoration:none;
            font-weight:bold;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>Admin Dashboard</h2>
    <p>Email: <?php echo $_SESSION['admin_email']; ?></p>
    <a href="logout.php" class="logout">Logout</a>
</div>

<table>
<tr>
    <th>ID</th>
    <th>User ID</th>
    <th>Service</th>
    <th>Date</th>
    <th>Time</th>
    <th>Status</th>
    <th>Update</th>
</tr>

<?php while($row = mysqli_fetch_assoc($appointments)){ ?>
<tr>
    <td><?= $row['appointment_id'] ?></td>
    <td><?= $row['user_id'] ?></td>
    <td><?= $row['service_name'] ?></td>
    <td><?= $row['appointment_date'] ?></td>
    <td><?= $row['appointment_time'] ?></td>
    <td><?= $row['status'] ?></td>
    <td>
        <form action="update_status.php" method="post">
            <input type="hidden" name="id" value="<?= $row['appointment_id'] ?>">
            <select name="status">
                <option <?= $row['status']=='Pending'?'selected':'' ?>>Pending</option>
                <option <?= $row['status']=='Approved'?'selected':'' ?>>Approved</option>
                <option <?= $row['status']=='Cancelled'?'selected':'' ?>>Cancelled</option>
            </select>
            <button type="submit">Save</button>
        </form>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
