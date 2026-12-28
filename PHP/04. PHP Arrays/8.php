<?php
$subjects = [
    ["marathi", 22, 50],
    ["english", 15, 50],
    ["hind", 35, 50],
    ["computer", 47, 50],
];

foreach($subjects as $sub){
    echo "{$sub[0]} has {$sub[1]} marks out of {$sub[2]}\n";
}
