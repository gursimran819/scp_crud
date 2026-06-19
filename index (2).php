<?php
require 'config.php';

$result = $conn->query("SELECT * FROM scp_foundation ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>SCP Foundation Records</title>

    <style>
        body{
            font-family:Arial;
            background:#f4f4f4;
            padding:30px;
        }

        h1{
            text-align:center;
        }

        .add{
            background:green;
            color:white;
            padding:10px;
            text-decoration:none;
            border-radius:5px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
            margin-top:20px;
        }

        th{
            background:#222;
            color:white;
            padding:12px;
        }

        td{
            padding:12px;
            border:1px solid #ddd;
        }

        a{
            text-decoration:none;
            padding:6px 10px;
            border-radius:5px;
            color:white;
        }

        .view{
            background:#3498db;
        }

        .edit{
            background:#f39c12;
        }

        .delete{
            background:#e74c3c;
        }
    </style>
</head>

<body>

<h1>SCP Foundation Records</h1>

<a class="add" href="create.php">+ Add New SCP</a>

<table>

<tr>
    <th>SCP #</th>
    <th>Class</th>
    <th>Description</th>
    <th>Clearance</th>
    <th>Image</th>
    <th>Actions</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>

<td><?php echo $row['scp_number']; ?></td>

<td><?php echo $row['object_class']; ?></td>

<td>
<?php echo substr($row['description'],0,100); ?>...
</td>

<td><?php echo $row['clearance_level']; ?></td>

<td>
<?php
if(!empty($row['image_url'])){
    echo "<img src='".$row['image_url']."' width='80'>";
}
?>
</td>

<td>

<a class="view"
href="view.php?id=<?php echo $row['id']; ?>">
View
</a>

<a class="edit"
href="edit.php?id=<?php echo $row['id']; ?>">
Edit
</a>

<a class="delete"
href="delete.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this SCP?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>