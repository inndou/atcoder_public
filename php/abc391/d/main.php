<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$dists = [];
for($i = 0; $i < $n; $i++) {
    [$x, $y] = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $dists[$x - 1] ??= new SplPriorityQueue();
    $dists[$x - 1]->insert([$i, $y - 1], - $y + 1);
}

$events = [];
$block_exists = array_fill(0, $n, true);
$events[0] = $block_exists;
while (true) {
    $flush_time_max = PHP_INT_MIN;
    $all_exist = true;
    foreach ($dists as $dist) {
        if($dist->isEmpty()) {
            $all_exist = false;
            break;
        }
        $values = $dist->extract();
        [$x, $flush_time] = $values;
        $flush_time_max = max($flush_time, $flush_time_max);
        $block_exists[$x] = false;
    }

    if($all_exist === true) {
        $events[$flush_time_max + 1] = $block_exists;
    } else {
        break;
    }
}
$events[pow(10, 9) + 1] = $block_exists;

$keys = array_keys($events);
[$q] = fscanf(STDIN, "%d");
for($i = 0; $i < $q; $i++) {
    [$t, $s] = array_map('intval', explode(' ', trim(fgets(STDIN))));

    // 二分探索
    $ok = -1;
    $ng = count($keys);
    while($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if ($keys[$mid] <= $t) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }

    $key = $keys[$ok];
    $ans = $events[$key][$s - 1];
    if($ans === true) {
        echo 'Yes' . PHP_EOL;
    } else {
        echo 'No' . PHP_EOL;
    }
}
