<?php
$arr = ["abcd", "abc", "de", "hjjj", "g", "wer"];

$min_count = strlen($arr[0]);
$max_count = strlen($arr[0]);

foreach ($arr as $i) {
    $min_count = min($min_count, strlen($i));
    $max_count = max($max_count, strlen($i));
}

echo "The shortest array length is {$min_count}. The longest array length is {$max_count}.";
