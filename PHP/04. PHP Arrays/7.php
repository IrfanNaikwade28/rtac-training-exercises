<?php
$arr1 = ["c1" => "Red", "c2" => "Green", "c3" => "White", "c4" => "Black"];
$arr2 = ["c2", "c4"];

$res = array_diff_key($arr1, array_flip($arr2));

print_r($res);
