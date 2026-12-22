<?php

@$con = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if (mysqli_connect_errno()) {
    echo "Өгөгдлийн сантай холбоход алдаа гарлаа: " . mysqli_connect_error();
}

function _select(&$stmt, &$count, $sql, $types, $sqlParams,  &  ...$bindParams)
{
    global $con;
    $stmt = mysqli_prepare($con, $sql);
    if (! is_null($types)) {
        mysqli_stmt_bind_param($stmt, $types, ...$sqlParams); // ... = spread operator arrayийг задлана
    }
    mysqli_stmt_execute($stmt);
    // store resultset горим нь өгөгдлийн сангаар 10GB өгөгдлийг ч авчирч магагдгүй буюу бүгдийг нь php-рүү аваад ирдэг
    mysqli_stmt_store_result($stmt);
    $count = mysqli_stmt_num_rows($stmt); // Нэгэнт бүгдийг нь аваад ирчихсэн бол тоолж болно.

    mysqli_stmt_bind_result($stmt, ...$bindParams);

}

function _selectAll(&$stmt, &$count, $sql,  &  ...$bindParams)
{
    // global $con;
    // $stmt = mysqli_prepare($con, $sql);
    // mysqli_stmt_execute($stmt);
    // // store resultset горим нь өгөгдлийн сангаар 10GB өгөгдлийг ч авчирч магагдгүй буюу бүгдийг нь php-рүү аваад ирдэг
    // mysqli_stmt_store_result($stmt);
    // $count = mysqli_stmt_num_rows($stmt); // Нэгэнт бүгдийг нь аваад ирчихсэн бол тоолж болно.

    // mysqli_stmt_bind_result($stmt, ...$bindParams);
    _select($stmt, $count, $sql, null, null, $bindParams);
}

function _fetch($stmt)
{
    return mysqli_stmt_fetch($stmt);
}

function _exec($sql, $types, $sqlParams, &$count)
{
    global $con;
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, $types, ...$sqlParams);
    $success = mysqli_stmt_execute($stmt);
    $count   = mysqli_stmt_affected_rows($stmt);
    _close_stmt($stmt);
    return $success;
}
function _close_stmt($stmt)
{
    mysqli_stmt_close($stmt);
    echo "<br> closed statement ";
}
function _close($stmt = null) // close connection
{
    if (! is_null($stmt)) {
        _close_stmt($stmt);
    }
    global $con;
    mysqli_close($con);
    echo "<br> closed connection ";
}
