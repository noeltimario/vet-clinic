<?php include 'db.php'; ?>

<?php
if(isset($_POST['save'])){
$conn->query("INSERT INTO veterinarian VALUES(
'{$_POST['id']}','{$_POST['fname']}','{$_POST['lname']}',
'{$_POST['addr']}','{$_POST['spec']}')");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Veterinarians</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="container mt-4">
<h2>Veterinarian Management</h2>

<form method="POST" class="card p-3">
<input name="id" placeholder="ID" class="form-control mb-2">
<input name="fname" placeholder="First Name" class="form-control mb-2">
<input name="lname" placeholder="Last Name" class="form-control mb-2">
<input name="addr" placeholder="Address" class="form-control mb-2">
<input name="spec" placeholder="Specialization" class="form-control mb-2">
<button name="save" class="btn btn-primary">Save</button>
</form>

<table class="table mt-3">
<tr><th>ID</th><th>Name</th><th>Specialization</th></tr>

<?php
$res = $conn->query("SELECT * FROM veterinarian");
while($r = $res->fetch_assoc()){
echo "<tr>
<td>{$r['vetID']}</td>
<td>{$r['vetFName']} {$r['vetLName']}</td>
<td>{$r['vetSpecial']}</td>
</tr>";
}
?>
</table>

<a href="index.php" class="btn btn-secondary">Back</a>
</body>
</html>