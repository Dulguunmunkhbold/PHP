<?php
echo "<br> this is LOGIN <br> ";
$stmt = _select('select * from users where id > ? and password = ?','is',[$id, $pass]);