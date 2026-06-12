<?php
$db_server = "127.0.0.1";
$db_user = "root";
$db_pass = "";
$db_name = "businessdb";
$db_port = 3307;

try{
$conn = mysqli_connect(
    $db_server,
    $db_user,
    $db_pass,
    $db_name,
    $db_port
);
}catch(mysqli_sql_exception){
    echo "Could not connect";
}

?>