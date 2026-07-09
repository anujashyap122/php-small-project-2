<?php
$i = 1;
foreach($_GET as $data) {
    global $i;
    echo "$data". " $i";
    $i++;
    echo "<br/>";
}





?>

