<?php
$arr = [
    "value1" => 3021,
    "value2" => 2365,
    "value3" => 5215,
    "value4" => 5214,
    "value5" => 2145,
];

$max_val = 0;
$max_index = 0;

foreach ($arr as $key => $val) {
    if ($max_val < $val) {
        $max_val = $val;
        $max_index = $key;
    }
}

echo $max_index;
