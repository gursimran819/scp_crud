<?php
require 'config.php';

$id = $_GET['id'];

if(isset($_POST['update'])){

    $scp = $_POST['scp_number'];
    $class = $_POST['object_class'];
    $containment = $_POST['containment_procedures'];
    $description = $_POST['description'];
    $clearance = $_POST['clearance_level'];
    $image = $_POST['image_url'];

    $sql = "UPDATE scp_foundation SET

    scp_number='$scp',
    object_class='$class',
    containment_procedures='$containment',
    description='$description',
    clearance_level='$clearance',
    image_url='$image'

    WHERE id=$id";

    $conn->query($sql);

    header("Location:index.php");
}

$result =
$conn->query(
"SELECT * FROM scp_foundation WHERE id=$id"
);

$row = $result->fetch_assoc();
?>

<h1>Edit SCP</h1>

<form method="post">

<p>SCP Number</p>
<input
type="text"
name="scp_number"
value="<?php echo $row['scp_number']; ?>">

<p>Object Class</p>
<input
type="text"
name="object_class"
value="<?php echo $row['object_class']; ?>">

<p>Containment Procedures</p>
<textarea name="containment_procedures"><?php echo $row['containment_procedures']; ?></textarea>

<p>Description</p>
<textarea name="description"><?php echo $row['description']; ?></textarea>

<p>Clearance Level</p>
<input
type="text"
name="clearance_level"
value="<?php echo $row['clearance_level']; ?>">

<p>Image URL</p>
<input
type="text"
name="image_url"
value="<?php echo $row['image_url']; ?>">

<br><br>

<input
type="submit"
name="update"
value="Update">

</form>