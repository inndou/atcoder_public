<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}




$queue = new SplPriorityQueue();
for($i = 0; $i < $n; $i++) {
    $a = $as[$i];
    if($i < 2) {
        $queue->insert($a, -$a);
        $base = $queue->top();
    } else if($i < 3) {
        $queue->insert($a, -$a);
        $base = $queue->top();
        echo $base . PHP_EOL;
    } else {
        $base = $queue->top();
        if($a > $base) {
            $queue->extract();
            $queue->insert($a, -$a);
            $base = $queue->top();
        }
        echo $base . PHP_EOL;
    }
}

//rsort($as);
//print_r($as);
//for($k = $n - 1; $k >= 2; $k--) {
//    echo $as[$k] . PHP_EOL;
//}


