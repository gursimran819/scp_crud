<?php
require 'config.php';

$id = $_GET['id'];

$conn->query(
"DELETE FROM scp_foundation WHERE id=$id"
);

header("Location:index.php");
exit();
?>