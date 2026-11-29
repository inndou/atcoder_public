<?php

//[$n] = fscanf(STDIN, "%d");
[$g, $m, $d, $k, $v] = fscanf(STDIN, "%d %d %d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

//$train_time = ($m - $g) / $v;
//
//if($g <= $d * $k) {
//    $human_time = $g / $d;
//} else {
//    $human_time = $k + ($g - $d * $k);
//}

$train_time = ($m - $g) * $d;

if($g <= $d * $k) {
    $human_time = $g * $v;
} else {
    $human_time = ($k + ($g - $d * $k)) * $v * $d;
}

if($train_time < $human_time) {
    echo 'No' . PHP_EOL;
} else {
    echo 'Yes' . PHP_EOL;
}
