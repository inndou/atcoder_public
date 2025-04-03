<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$queue = new SplPriorityQueue();
$queue->setExtractFlags(SplPriorityQueue::EXTR_BOTH);
$len = 0;
$anss = [];
for($time = 0; $time < $n; $time++) {
    $stone_add = $queue->count();
    // 追加
    $stone_cur = $as[$time] + $stone_add;
    $queue->insert([$stone_cur, $time], -($stone_cur + $time));

    // 石が空になったら除去
    while ($queue->isEmpty() === false) {
        $value_tmps = $queue->top();

        if (-$value_tmps['priority'] < $time + 1) {
            $values = $queue->extract();
            $anss[$values['data'][1]] = 0;
        } else {
            break;
        }
    }
}

while($queue->isEmpty() === false) {
    $values = $queue->extract();
    $anss[$values['data'][1]] = $values['data'][0] - $n + $values['data'][1] + 1;
}

ksort($anss);
echo implode(' ', $anss) . PHP_EOL;


