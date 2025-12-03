<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];


$queue = new SplPriorityQueue();
for($i = 0; $i < $n; $i++) {
    $queue->insert([$i + 1, 1], -($i + 1));
}


for($i = 0; $i < $q; $i++) {
    [$x, $y] = array_map('intval', explode(' ', trim(fgets(STDIN))));

    $total_cnt = 0;
    while($queue->isEmpty() === false) {
        [$version, $cnt] = $queue->top();
        if($version <= $x) {
            $queue->extract();
            $total_cnt += $cnt;
        } else {
            break;
        }
    }
    $queue->insert([$y, $total_cnt], -($y));
    echo $total_cnt . PHP_EOL;
}

//$anss = [];
//while($queue->isEmpty() === false) {
//    [$version, $cnt] = $queue->top();
//    $anss[] = $cnt;
//}
