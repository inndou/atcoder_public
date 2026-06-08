<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $d] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}
$mod = pow(10, 9) + 7;

$main_queue = new SplPriorityQueue();
$time_max = -1;
for($time = 0; $time < $h; $time++) {
    [$s, $t] = fscanf(STDIN, "%d %d");
    if($s + $d <= $t) {
        $main_queue->insert([$s + $d, $t], -($s + $d));
        $time_max = max($time_max, $s + $d);
        $time_max = max($time_max, $t);
    }
}

$sub_queue = new SplPriorityQueue();
$ans = 0;
$sum = 0;
for($time = 0; $time <= $time_max; $time++) {
//foreach ($times as $time) {
    // main出る
    while($main_queue->isEmpty() === false && $main_queue->top()[0] === $time) {
        // sub入る
        [$s_delta, $t] = $main_queue->extract();
        $sub_queue->insert([$s_delta, $t], -$t);
        $sum++;
    }

    if($sum > 1) {
        $ans = gmp_add($ans, factorial($sum - 1, $mod));
    }

    $is_first = true;
    while($sub_queue->isEmpty() === false && $sub_queue->top()[1] === $time) {
        // sub出る
        $sub_queue->extract();
        $sum--;
        $is_first = false;
    }
}

echo $ans . PHP_EOL;

function factorial(int $n, int $mod): int {
    $ans = 1;
    for($i = 1; $i <= $n; $i++) {
        $ans = ($ans * $i) % $mod;
    }
    return $ans;
}

