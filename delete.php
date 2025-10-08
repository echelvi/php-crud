<?php
include 'db.php';

$id = $_GET['id'];

$sql = "DELETE FROM users WHERE id=$id";
if ($conn->query($sql)) {
    header("Location: index.php?msg=User Deleted Successfully");
    exit;
} else {
    echo "Error: " . $conn->error;
}
?>
