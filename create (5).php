<?php
require 'config.php';

if(isset($_POST['submit'])){

    $scp = $_POST['scp_number'];
    $class = $_POST['object_class'];
    $containment = $_POST['containment_procedures'];
    $description = $_POST['description'];
    $clearance = $_POST['clearance_level'];
    $image = $_POST['image_url'];

    $sql = "INSERT INTO scp_foundation
    (scp_number, object_class,
    containment_procedures,
    description,
    clearance_level,
    image_url)

    VALUES
    ('$scp','$class','$containment',
    '$description','$clearance','$image')";

    $conn->query($sql);

    header("Location:index.php");
}
?>

<h1>Add New SCP</h1>

<form method="post">

<p>SCP Number</p>
<input type="text" name="scp_number">

<p>Object Class</p>
<input type="text" name="object_class">

<p>Containment Procedures</p>
<textarea name="containment_procedures"></textarea>

<p>Description</p>
<textarea name="description"></textarea>

<p>Clearance Level</p>
<input type="text" name="clearance_level">

<p>Image URL</p>
<input type="text" name="image_url">

<br><br>

<input type="submit"
name="submit"
value="Save">

</form>
