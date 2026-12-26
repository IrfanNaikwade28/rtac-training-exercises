<?php
// a. Arithmetic Operation
$addition = 30 + 40;
$substraction = 30 - 40;
$division = 30 / 40;
$multi = 30*40;
$exponent = 30 ** 40;
$mod = 30 % 40;

// b. find highest
$a = 10;
$b = 30;
$c = 40;
if($a > $b && $a > $c){
    echo "a is highest ".$a;
}elseif($b > $c){
    echo "b is highest".$b;
}else{
    echo "c is highest".$c;
}
echo "<br>";

// c. check number exist in arr
$arr = [10, 20, 30, 40, 50, 60, 70];
$b = 50;

foreach($arr as $val){
    if($val == $b){
        echo "Value exist in Array..!";
    }
}
echo "<br>";

// d. find count of number
$a = array(2,3,4,2,4,2);
$count = 0;
foreach($a as $elem){
    if($elem == 2){
        $count++;
    }
}
echo "2 Occurs ". $count. " times";
echo "<br>";

// e. number comparison
$a = 40;
$b = 30;
$c = 40;

if($a == $b && $b == $c){
    echo "True";
}
if($a == $b || $b == $c || $a == $c ){
    echo "True";
}
echo "<br>";

// f. condition assignment
$n1 = 1;
$n2 = 2;

$res = $n1 < $n2 ? $n1 : $n2;

echo $res;
echo "<br>";

// g. show day of week

$day = 5;

switch($day){
    case 1:
        echo "Its Monday";
        break;
    case 2:
        echo "Its Tuesday";
        break;
    case 3:
        echo "Its Wednesday";
        break;
    case 4:
        echo "Its Thurday";
        break;
    case 5:
        echo "Its Friday";
        break;
    case 6:
        echo "Its Saturday";
        break;
    case 7:
        echo "Its Sunday";
        break;
    default:
        echo "Invalid Input..!";
}

echo "<br>";

// h. multiply by 2

$arr = [1,2,3,4];

foreach($arr as $i){
    echo $i*2 ."<br>";
}

echo "<br>";

// i. show values from associate arr
$a = array(
   "one" => 1,
   "two" => 2,
   "three" => 3,
   "seventeen" => 17
);

foreach($a as $key=>$val){
    echo $val . " ";
}
