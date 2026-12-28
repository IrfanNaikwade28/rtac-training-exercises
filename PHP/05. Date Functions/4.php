<?php
$datetime = "2011-01-01";
$timestamp = strtotime($datetime);
$before = strtotime("-40 days", $timestamp);
$after = strtotime("+40 days", $timestamp);

echo "Original date : " . $datetime;
echo "\n";
echo "Before 40 days : " . date("Y-m-d", $before);
echo "\n";
echo "After 40 days : " . date("Y-m-d", $after);
echo "\n";
