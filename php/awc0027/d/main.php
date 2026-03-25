<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$hs_queue = new SplPriorityQueue();
for($i = 0; $i < $n; $i++) {
    [$h, $s] = fscanf(STDIN, "%d %d");
    $hs_queue->insert([$h, $s], -$h);
}

$ps = array_map('intval', explode(' ', trim(fgets(STDIN))));
sort($ps);

$ans = 0;
$main_queue = new SplPriorityQueue();
foreach($ps as $p) {
    while($hs_queue->isEmpty() === false && $hs_queue->top()[0] <= $p) {
        [$h, $s] = $hs_queue->extract();
        $main_queue->insert([$h, $s], $s);
    }

    if($main_queue->isEmpty() === false) {
        [$h, $s] = $main_queue->extract();
        $ans += $s;
    } else {
        echo '-1' . PHP_EOL;
        exit;
    }
}
echo $ans . PHP_EOL;



