<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $num_in_shop_max] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}
$in_queue = new SplPriorityQueue();
for($j = 0; $j < $n; $j++) {
    [$start_time, $complete_time, $num] = fscanf(STDIN, "%d %d %d");
    $in_queue->insert([$start_time, $complete_time, $num], -$start_time);
}


$time = 0;
$num_in_shop = 0;
$out_queue = new SplPriorityQueue();
while($in_queue->isEmpty() === false) {
    // 退店処理
    if($out_queue->isEmpty() === false) {
        [$start_time, $complete_time, $num] = $out_queue->top();
        if ($complete_time <= $time) {
            $out_queue->extract();
            $num_in_shop -= $num;
        }
    }

    // 入店処理
    $is_full = false;
    if($in_queue->isEmpty() === false) {
        [$start_time, $complete_time, $num] = $in_queue->top();
        if ($start_time <= $time) {
            if($num_in_shop + $num <= $num_in_shop_max) {

                echo $time . PHP_EOL;

                [$start_time, $complete_time, $num] = $in_queue->extract();
                $out_queue->insert([$start_time, $complete_time + $time, $num], -($complete_time + $time)); // 入店してからの時間を追加
                $num_in_shop += $num;
            } else {
                $is_full = true; // 満席
            }
        }
    }
//
//    // 入店処理
//    if($in_queue->isEmpty() === false) {
//        [$start_time, $complete_time, $num] = $in_queue->extract();
//        $out_queue->insert([$start_time, $complete_time, $num], -$complete_time);
//    }

    if($in_queue->isEmpty() === true && $out_queue->isEmpty() === true) {
        break;
    }
    $times = [];
    if($in_queue->isEmpty() === false) {
        if($is_full === false) { // 満席の場合、またない
            $times[] = $in_queue->top()[0];
        }
    }
    if($out_queue->isEmpty() === false) {
        $times[] = $out_queue->top()[1];
    }
    $time = max($time, min($times)); // 現在時を超えない
}

























