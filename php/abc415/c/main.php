<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


for ($i = '0'; $i < $t; $i++) {
    [$n] = fscanf(STDIN, "%d");
    [$s] = fscanf(STDIN, "%s");


//    $start = str_repeat('0', $n);
    $start = 0;
    $queue = new SplQueue();
    $queue->enqueue($start);
    $dists = array_fill(0, 1 << $n, PHP_INT_MAX);
    $dists[0] = 0;

    while ($queue->isEmpty() === false) {
        $node = $queue->dequeue();
        $dist = $dists[$node];

        for ($j = 0; $j < $n; $j++) {
            $neighbor_node = $node | 1 << $j;

            // 探索済み
            if($dists[$neighbor_node] !== PHP_INT_MAX) {
                continue;
            }

            // 危険
            if($s[$neighbor_node - 1] === '1') {
                continue;
            }

            $queue->enqueue($neighbor_node);
            $dists[$neighbor_node] = $dist + 1;
        }
    }

    if($dists[(1 << $n) - 1] === PHP_INT_MAX) {
        echo 'No' . PHP_EOL;
    } else {
        echo 'Yes' . PHP_EOL;
    }
}


