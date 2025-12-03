<?php

[$q] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$queue = new SplPriorityQueue();

$t_sum = 0;
for($i = 0; $i < $q; $i++) {
    $queries = array_map('intval', explode(" ", fgets(STDIN)));

    if($queries[0] === 1) {
        $queue->insert($t_sum, -$t_sum);
    } else if($queries[0] === 2) {
        $t = $queries[1];
        $t_sum += $t;
    } else {
        $h = $queries[1];
        $ans = 0;
        while ($queue->isEmpty() === false && $t_sum - $queue->top() >= $h) {
            $ans++;

            $queue->extract();
        }
        echo $ans . PHP_EOL;
    }
}





//$queue = new SplQueue();
//$timer_total = 0;
//while ($stdin = trim(fgets(STDIN))) {
//	$queries = explode(' ', $stdin);
//
//	if($queries[0] === '1') {
//        $queue->enqueue($timer_total);
//	} elseif ($queries[0] === '2') {
//		$t = intval($queries[1]);
//        $timer_total += $t;
//	} else {
//        $h = intval($queries[1]);
//        $ans = 0;
//        while ($queue->isEmpty() === false) {
//            $timer = $queue->bottom();
//            if($timer_total - $timer >= $h) {
//                $queue->dequeue();
//                $ans++;
//            } else {
//                break;
//            }
//        }
//        echo $ans . PHP_EOL;
//	}
//}
//
