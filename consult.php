<?php include 'db.php'; ?>

<?php
if(isset($_POST['save'])){
$conn->query("INSERT INTO consultation VALUES(
'{$_POST['id']}','{$_POST['pet']}','{$_POST['vet']}',
NOW(),'{$_POST['diag']}','{$_POST['pres']}')");
}
?>