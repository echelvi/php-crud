<?php
include 'db.php';

if (isset($_POST['state_id'])) {
    $state_id = intval($_POST['state_id']);
    $result = $conn->query("SELECT * FROM districts WHERE state_id = $state_id");

    echo '<option value="">Select District</option>';
    while ($row = $result->fetch_assoc()) {
        echo "<option value='{$row['id']}'>{$row['name']}</option>";
    }
}
?>
