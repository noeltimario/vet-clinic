<?php include 'db.php'; ?>

<h2>Consultation Inquiry</h2>

<form method="GET">
<input name="petID" placeholder="Search Pet ID" class="form-control mb-2">
<button class="btn btn-primary">Search</button>
</form>

<?php
if(isset($_GET['petID'])){
$id = $_GET['petID'];

$res = $conn->query("
SELECT COUNT(*) as total 
FROM consultation 
WHERE petID='$id'
");

$data = $res->fetch_assoc();

echo "<h4>Total Consultations: ".$data['total']."</h4>";
}
?>