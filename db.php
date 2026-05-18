<?php
$conn = new mysqli("localhost", "root", "", "dms");
if ($conn->connect_error) {
    die("DB error");
}
?>