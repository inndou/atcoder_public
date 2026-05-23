<?php

[$x] = fscanf(STDIN, "%d");
[$q] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$queue_small = new SplPriorityQueue();
$queue_big = new SplPriorityQueue();
$middle = $x;
for($i = 0; $i < $q; $i++) {
    [$a, $b] = fscanf(STDIN, "%d %d");
    if($a > $b) {
        [$a, $b] = [$b, $a];
    }

    if($b < $middle) {
        $queue_big->insert($middle, -$middle);
        $queue_small->insert($a, $a);
        $queue_small->insert($b, $b);
        $middle = $queue_small->extract();
    } else if($a > $middle) {
        $queue_small->insert($middle, $middle);
        $queue_big->insert($a, -$a);
        $queue_big->insert($b, -$b);
        $middle = $queue_big->extract();
    } else if($a <= $middle && $middle <= $b) {
        $queue_small->insert($a, $a);
        $queue_big->insert($b, -$b);
    }
    echo $middle . PHP_EOL;
}

