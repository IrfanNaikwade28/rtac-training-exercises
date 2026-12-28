<?php
$date = date_create("25 April 2014");
$interval = date_interval_create_from_date_string("35 days");

date_add($date, $interval);
echo date_format($date, "d-m-Y");
echo "\n";
