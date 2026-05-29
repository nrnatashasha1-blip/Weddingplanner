<?php
session_start();
include "../config/db.php";

if($_SESSION['role']!="admin"){
header("Location: ../index.php");
exit();
}

$result=mysqli_query($conn,"SELECT * FROM users");
?>

<h2>User List</h2>

<table border="1">

<tr>
<th>ID</th>
<th>Name</th>
<th>Username</th>
<th>Role</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['username']; ?></td>
<td><?php echo $row['role']; ?></td>

</tr>

<?php } ?>

</table>