<?php
$datetime = "2012-12-21";
$date = date_create($datetime);


$interval = date_interval_create_from_date_string("1 month");
date_add($date, $interval);
echo date_format($date, "Y-m-d");
echo "\n";
