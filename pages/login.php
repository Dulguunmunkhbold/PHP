<?php
echo "<br> this is LOGIN <br> ";

_select($stmt, $count, 'select id, name from users where id >= ? and name = ?',
    'is',
    [1, "Dulguun"],
    $id, $name);
echo "<br> count = " . $count . "<br>";
while (_fetch($stmt)) {
    echo "*{$id}: {$name}<br>";
}
// $success = _exec("Update users set name = ? where id = ?",
//     'si',
//     ['NaranBaatar', 3],
//     $count
// );

$success = _exec("delete from users where id  = ?",
    'i',
    [3],
    $count
);
echo "<br> count = {$count}";
echo "success = {$success}";
_selectAll($stmt, $count, "select id from users", $id);
while (_fetch($stmt)) {
    echo "<br>id : " . $id;
}
//_close_stmt($stmt); // close хийж байж STORE RESULTSET ээр ирсэн олон өгөгдлийг чөлөөлнө.
_close($stmt);
