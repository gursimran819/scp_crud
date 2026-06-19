<?php
require 'config.php';

$id = $_GET['id'];

$result =
$conn->query(
"SELECT * FROM scp_foundation WHERE id=$id"
);

$row = $result->fetch_assoc();
?>

<h1><?php echo $row['scp_number']; ?></h1>

<p>
<b>Object Class:</b>
<?php echo $row['object_class']; ?>
</p>

<p>
<b>Containment Procedures:</b><br>
<?php echo $row['containment_procedures']; ?>
</p>

<p>
<b>Description:</b><br>
<?php echo $row['description']; ?>
</p>

<p>
<b>Clearance Level:</b>
<?php echo $row['clearance_level']; ?>
</p>

<?php
if(!empty($row['image_url'])){
?>

<img
src="<?php echo $row['image_url']; ?>"
width="300">

<?php } ?>

<br><br>

<a href="index.php">
Back
</a>