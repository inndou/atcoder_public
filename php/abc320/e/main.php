<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$queue = new SplPriorityQueue();
$time_member_nums = [];
for($i = 0; $i < $n; $i++) {
    $time_member_nums[1] ??= 0;
    $time_member_nums[1]++;
    $additional_priority = $time_member_nums[1] - 1;
    $queue->insert([$i, 1], -(1 + $additional_priority * 0.0000000001));
}

$member_weights = array_fill(0, $n, 0);
for($i = 0; $i < $m; $i++) {
    [$time_cur, $weight, $s] = array_map('intval', explode(' ', trim(fgets(STDIN))));

    // そもそも誰もいない(可能性なし？)
    if($queue->isEmpty() === true) {
        continue;
    }

    // 時間的に誰もいない
    if($queue->top()[1] > $time_cur) {
        continue;
    }

    // 取り出す処理
    [$member, $time_pre] = $queue->extract();
    $time_member_nums[$time_pre]--;
    $member_weights[$member] += $weight;

    // 入れる処理
    $time_member_nums[$time_cur + $s] ??= 0;
    $time_member_nums[$time_cur + $s]++;
    $additional_priority = $time_member_nums[$time_cur + $s] - 1;
    $queue->insert([$member, $time_cur + $s], -($time_cur + $s + $additional_priority * 0.0000000001));
}

foreach ($member_weights as $member => $weight) {
    echo $weight . PHP_EOL;
}


