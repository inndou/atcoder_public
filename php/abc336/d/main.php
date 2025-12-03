<?php

[$n] = fscanf(STDIN, "%d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));

$left_steps = array_fill(0, $n + 1, 0);
for($i = 1; $i < $n + 1; $i++) {
    $left_steps[$i] = min($as[$i - 1], $left_steps[$i - 1] + 1);
}
$right_steps = array_fill(0, $n + 1, 0);
for($i = $n - 1; $i >= 0; $i--) {
    $right_steps[$i] = min($as[$i], $right_steps[$i + 1] + 1);
}

//var_dump($left_steps);
//var_dump($right_steps);

$ans = 0;
for($i = 1; $i < $n; $i++) {
    $ans = max($ans, min($left_steps[$i], $right_steps[$i - 1]));
}
if($n === 1) {
    echo 1 . PHP_EOL;
} else {
    echo $ans . PHP_EOL;
}





//array_unshift($as, 0);
//array_push($as, 0);
//$n += 2;
//
//$increases[0] = 0;
//for($i = 1; $i < $n; $i++) {
//	$increases[$i] = min($increases[$i - 1] + 1, $as[$i]);
//}
//$decreases[$n - 1] = 0;
//for($i = $n - 2; $i > 0; $i--) {
//	$decreases[$i] = min($as[$i], $decreases[$i + 1] + 1);
//}
//
//$ans = 0;
//for($i = 1; $i < $n; $i++) {
//	$height = min($increases[$i], $decreases[$i]);
//	$ans = max($ans, $height);
//}
//
//echo $ans . PHP_EOL;
//

// TODO 20250910 考察に多少の時間が掛かっている


