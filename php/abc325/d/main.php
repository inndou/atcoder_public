<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$start_time_queue = new SplPriorityQueue();
$stop_time_queue = new SplPriorityQueue();
for($i = 0; $i < $n; $i++) {
    [$t, $d] = fscanf(STDIN, "%d %d");
    $start_time_queue->insert([$i, $t, $d, $t + $d], -$t);
}

$ans = 0;
$now_time = 1;
while(true) {
    while ($start_time_queue->isEmpty() === false && $start_time_queue->top()[1] <= $now_time) { // 開始
        [$index, $start_time, $duration, $stop_time] = $start_time_queue->extract();
        $stop_time_queue->insert([$index, $start_time, $duration, $stop_time], -$stop_time); // 停止が速い
    }

    $has_print = false;
    while ($stop_time_queue->isEmpty() === false && $stop_time_queue->top()[3] <= $now_time) { // 出るときに印字できるので=含む
        $stop_time_queue->extract();
        $has_print = true;
    }

    if($has_print === true) {
        $ans++;
    } else {
        if ($stop_time_queue->isEmpty() === false) {
            [$index, $start_time, $duration, $stop_time] = $stop_time_queue->extract();
            $ans++;
        }
    }

    if($start_time_queue->isEmpty() === true && $stop_time_queue->isEmpty() === true) {
        break;
    }

    $now_time++; // TODO 問題あり
}

echo $ans . PHP_EOL;

