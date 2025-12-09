<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$member_queue = new SplPriorityQueue();
for($i = 0; $i < $n; $i++) {
    $member_queue->insert($i, -$i);
}

$member_weights = array_fill(0, $n, 0);
$time_queue = new SplPriorityQueue();
for($i = 0; $i < $m; $i++) {
    [$time_cur, $weight, $additional_time] = array_map('intval', explode(' ', trim(fgets(STDIN))));

    // 時間になるまでメンバーの調整
    while ($time_queue->isEmpty() === false && $time_queue->top()[1] <= $time_cur) {
        [$additional_menber] = $time_queue->extract();

        $member_queue->insert($additional_menber, -$additional_menber);
    }

    if($member_queue->isEmpty() === false) {
        $member = $member_queue->extract();
        $member_weights[$member] += $weight;
        $time_queue->insert([$member, $time_cur + $additional_time], -($time_cur + $additional_time));
    }
}

foreach ($member_weights as $member => $weight) {
    echo $weight . PHP_EOL;
}


// TODO 20250823 ok 方針にぶれあり 面白い問題

