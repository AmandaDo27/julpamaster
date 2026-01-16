<?php
include "config.php";
$q = mysqli_query($conn, "SELECT nokartu FROM tmprfid LIMIT 1");
echo json_encode(mysqli_fetch_assoc($q));