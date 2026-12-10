<?php
// TODO: output the numbers from 1 to 25
$max = $_GET["input"] ?? 25;
for ($i = 1; $i <= $max; $i++) {
    echo "<li>" . $i . "</li>";
}
?>
