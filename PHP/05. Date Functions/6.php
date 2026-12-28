<?php
$datetime1 = date_create("2022-03-15");
$datetime2 = date_create("2022-12-12");

$diff = date_diff($datetime1, $datetime2);

echo "+" . date_interval_format($diff, "%a days");

echo "\n";
