<?php

[$t] = fscanf(STDIN, "%d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

// メモ化再帰
for($roop = 0; $roop < $t; $roop++) {
    [$x_start, $y, $k] = fscanf(STDIN, "%d %d %d");

    $queue = new SplQueue();
    $queue->enqueue($x_start);
    $dists = [];
    $dists[$x_start] = 0;

    if($x_start === $y) {
        echo 0 . PHP_EOL;
        continue;
    }

    while($queue->isEmpty() === false) {
        $x = $queue->dequeue();
        $dist = $dists[$x];

        $y_target = intdiv($x, $k);
        if($y_target === $y) {
            echo $dist + 1 . PHP_EOL;
            break;
        }
        if(isset($dists[$y_target]) === false) {
            $queue->enqueue($y_target);
            $dists[$y_target] = $dist + 1;
        }

        if($x * $k >= $y && $x * $k <= $y + $k - 1) {
            echo $dist + 1 . PHP_EOL;
            break;
        }

        for($i = 0; $i < $k; $i = $i++) {
            $y_target = $x * $k + $i;
            if($y_target === $y) {
                echo $dist + 1 . PHP_EOL;
                break 2;
            }
            if(isset($dists[$y_target]) === false) {
                $queue->enqueue($y_target);
                $dists[$y_target] = $dist + 1;
            }
        }
    }

}



