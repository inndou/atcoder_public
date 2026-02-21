<?php

[$t] = fscanf(STDIN, "%d");
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


for ($i = 0; $i < $t; $i++) {
    [$n, $d] = fscanf(STDIN, "%d %d");
    $as = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $bs = array_map('intval', explode(' ', trim(fgets(STDIN))));

    $queue = new SplPriorityQueue();
    for($j = 0; $j < $n; $j++) {
        $a = $as[$j];
        $b = $bs[$j];
        for($k = 0; $k < $a; $k++) {
            $queue->insert($j, -$j);
        }
        for($k = 0; $k < $b; $k++) {
            $queue->extract();
        }
        while ($queue->isEmpty() === false && $queue->top() <= $j - $d) {
            $queue->extract();
        }
    }

    echo $queue->count() . PHP_EOL;
}



