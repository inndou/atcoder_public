<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$arrays = [];
for($i = 0; $i < $n; $i++) {
    $a = $as[$i];
    $arrays[] = $a % $k;
}
sort($arrays);
//print_r($arrays);

$first = $arrays[0];
$ans_min = $first;
$ans_max = $first;
for($i = 1; $i < $n; $i++) {
    $value = $arrays[$i];
    if($value - $ans_min > $ans_max - ($value - $k)) {
        $ans_min = min($ans_min, $value - $k);
//        $value_max = $value;
    } else {
        $ans_max = max($ans_max, $value);
//        $value_min = $value - $k;
    }
}
//echo $ans_min . ' ' . $ans_max . PHP_EOL;

//if($ans_min === PHP_INT_MAX || $ans_max === PHP_INT_MIN) {
//    echo  0 . PHP_EOL;
//    exit;
//}
echo $ans_max - $ans_min . PHP_EOL;
