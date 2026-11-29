<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$waiting_queue = new SplPriorityQueue();
$main_queue = new SplPriorityQueue();
for($i = 0; $i < $n; $i++) {
    [$t, $d] = fscanf(STDIN, "%d %d");
    $waiting_queue->insert([$t, $d], -$t);
}

$time = 1;
$ans = 0;
while ($main_queue->isEmpty() === false || $waiting_queue->isEmpty() === false) {
    while ($waiting_queue->isEmpty() === false) {
        if($waiting_queue->top()[0] <= $time) {
            [$t, $d] = $waiting_queue->extract();
            $main_queue->insert([$t, $d], -($t + $d));
        } else {
            if($main_queue->isEmpty() === true) {
                // $main_queueが空にならないように調整
                [$t, $d] = $waiting_queue->extract();
                $main_queue->insert([$t, $d], -($t + $d));
                $time = $t;
            } else {
                break;
            }
        }
    }

    while($main_queue->isEmpty() === false) {
        if($time <= $main_queue->top()[0] + $main_queue->top()[1]) {
            [$t, $d] = $main_queue->extract();
            $time++;
            $ans++;
            break;
        } else {
            [$t, $d] = $main_queue->extract();
        }
    }
}
echo $ans . PHP_EOL;


//$start_time_queue = new SplPriorityQueue();
//$stop_time_queue = new SplPriorityQueue();
//$progress_time_bools = [];
//for($i = 0; $i < $n; $i++) {
//    [$t, $d] = fscanf(STDIN, "%d %d");
//    $start_time_queue->insert([$i, $t, $d, $t + $d], -$t);
//    $progress_time_bools[$t] = true;
//    $progress_time_bools[$t + $d] = true;
//}
//$progress_times = array_keys($progress_time_bools);
//sort($progress_times);
//
//$ans = 0;
//while(true) {
//    while ($start_time_queue->isEmpty() === false && $start_time_queue->top()[1] <= $now_time) { // 開始基準
//        [$index, $start_time, $duration, $stop_time] = $start_time_queue->extract();
//        $stop_time_queue->insert([$index, $start_time, $duration, $stop_time], -$stop_time);
//    }
//
//    while($stop_time_queue->isEmpty() === false && $stop_time_queue->top()[3] < $now_time) { // 停止基準(間に合ってない)
//        $stop_time_queue->extract();
//    }
//
//    if($start_time_queue->isEmpty() === true && $stop_time_queue->isEmpty() === true) { // どちらも空の場合、完了
//        break;
//    }
//
//    if($stop_time_queue->isEmpty() === true) { // 停止基準が空の場合、時間を一気に進める
//        $now_time = $start_time_queue->top()[1];
//        continue;
//    }
//
//    // 停止基準(間に合ってる)
//    $stop_time_queue->extract();
//    $ans++;
//    $now_time++; // 時間を1つ進める
//
//}
//
//echo $ans . PHP_EOL;






// 20250828 TODO かなり苦戦。1秒単位で何回もできると、それを実装するアルゴリズム
// 20251126 TODO pythonで実装。商品1,2 が印字機の範囲から出る。商品1 に印字するの部分は、商品1に印字するのみでok(商品2は次週に勝手に除外される)