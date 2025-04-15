<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

//$divisor_set = new \Ds\Set();
//for($i = 1; $i * $i <= $n; $i++) {
//    if($n % $i == 0) {
//        $divisor_set->add($i);
//        $divisor_set->add(intdiv($n, $i));
//    }
//}
//
//foreach ($divisor_set as $divisor) {
//    echo $divisor . PHP_EOL;
//}

$divisor_set = [];
for($i = 1; $i * $i <= $n; $i++) {
    if($n % $i == 0) {
        $divisor_set[$i] = true;
        $divisor_set[intdiv($n, $i)] = true;
    }
}

echo implode(PHP_EOL, array_keys($divisor_set)) . PHP_EOL;

//foreach ($divisor_set as $divisor) {
//    echo $divisor . PHP_EOL;
//}
