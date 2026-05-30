<?php
include '../config.php';
if($_SESSION['role']!='admin'){ die("Access Denied"); }

$users=$conn->query("SELECT id,full_name,email,blood_group FROM users");
?>

<link rel="stylesheet" href="../css/style.css">
<div class="content">
<h2>Admin Panel</h2>

<table>
<tr><th>ID</th><th>Name</th><th>Email</th><th>Blood</th></tr>
<?php while($row=$users->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['full_name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['blood_group']; ?></td>
</tr>
<?php } ?>
</table>
</div>