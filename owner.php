<?php include 'db.php'; ?>

<?php
if(isset($_POST['save'])){
$conn->query("INSERT INTO pet_owner VALUES(
'{$_POST['id']}','{$_POST['fname']}','{$_POST['lname']}',
'{$_POST['bdate']}','{$_POST['tel']}')");
}
?>

<!-- UI similar to vet.php -->