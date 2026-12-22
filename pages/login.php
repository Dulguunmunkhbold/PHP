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
//_close_stmt($stmt); // close хийж байж STORE RESULTSET ээр ирсэн олон өгөгдлийг чөлөөлнө.
_close($stmt);
