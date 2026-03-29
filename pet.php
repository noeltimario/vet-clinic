<select name="owner">
<?php
$res = $conn->query("SELECT * FROM pet_owner");
while($o=$res->fetch_assoc()){
echo "<option value='{$o['petOwnerID']}'>{$o['petOwnerFName']}</option>";
}
?>
</select>