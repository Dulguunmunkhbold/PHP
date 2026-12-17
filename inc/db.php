<?php
$con = mysqli_connect('DB_HOST','DB_USER', 'DB_PASSWORD','DB_NAME');
if(mysqli_connect_errno()){
    echo "Өгөгдлийн сантай холбоход алдаа гарлаа: " . mysqli_connect_error();
}

function _select($sql , $types, $sqlParams){
    global $con;
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, $types, ...$sqlParams);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt,)
    return;
}