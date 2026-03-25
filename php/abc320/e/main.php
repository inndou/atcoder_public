<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$main_queue = new SplPriorityQueue();
for($i = 0; $i < $n; $i++) {
    $main_queue->insert($i, -$i);
}

$leave_queue = new SplPriorityQueue();

$target_weights = array_fill(0, $n, 0);
for($i = 0; $i < $m; $i++) {
    [$time, $weight, $additional_time] = array_map('intval', explode(' ', trim(fgets(STDIN))));

    while($leave_queue->isEmpty() === false && $leave_queue->top()[1] <= $time) {
        [$target, $time_with_additional_time] = $leave_queue->extract();
        $main_queue->insert($target, -$target);
    }

    if($main_queue->isEmpty() === true) continue; // 空の場合

    // ソーメンの受け取り
    $target = $main_queue->extract();
    $target_weights[$target] += $weight;
    $leave_queue->insert([$target, $time + $additional_time], -($time + $additional_time));
}

echo implode("\n", $target_weights) . PHP_EOL;








//$member_queue = new SplPriorityQueue();
//for($i = 0; $i < $n; $i++) {
//    $member_queue->insert($i, -$i);
//}
//
//$member_weights = array_fill(0, $n, 0);
//$time_queue = new SplPriorityQueue();
//for($i = 0; $i < $m; $i++) {
//    [$time_cur, $weight, $additional_time] = array_map('intval', explode(' ', trim(fgets(STDIN))));
//
//    // 時間になるまでメンバーの調整
//    while ($time_queue->isEmpty() === false && $time_queue->top()[1] <= $time_cur) {
//        [$additional_menber] = $time_queue->extract();
//
//        $member_queue->insert($additional_menber, -$additional_menber);
//    }
//
//    if($member_queue->isEmpty() === false) {
//        $member = $member_queue->extract();
//        $member_weights[$member] += $weight;
//        $time_queue->insert([$member, $time_cur + $additional_time], -($time_cur + $additional_time));
//    }
//}
//
//foreach ($member_weights as $member => $weight) {
//    echo $weight . PHP_EOL;
//}


// TODO 20250823 ok 方針にぶれあり 面白い問題

