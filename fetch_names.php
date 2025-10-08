<?php
include 'db.php';

if(isset($_POST["query"])) {
    $query = $conn->real_escape_string($_POST["query"]);
    $result = $conn->query("SELECT name FROM users WHERE name LIKE '%".$query."%' LIMIT 5");

    if($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo '<a href="#" class="list-group-item list-group-item-action nameItem">'.$row["name"].'</a>';
        }
    } else {
        echo '<a href="#" class="list-group-item list-group-item-action disabled">No match found</a>';
    }
}
?>
