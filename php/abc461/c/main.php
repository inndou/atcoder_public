<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k, $m] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$queue = new SplPriorityQueue();
for($i = 1; $i < $n + 1; $i++) {
    [$c, $v] = fscanf(STDIN, "%d %d");
    $c--;
    $queue->insert([$c, $v], $v);
}


$colors = [];
$total_cnt = 0;
$color_cnt = 0;
$ans = 0;
$queue_sub = new SplQueue();
while($queue->isEmpty() === false) {
    [$c, $v] = $queue->extract();
    if($color_cnt < $m) {
        if (isset($colors[$c]) === true) {
            $queue_sub->enqueue([$c, $v]);
        } else {
            $ans += $v;
            $total_cnt++;
            $color_cnt++;
            $colors[$c] = true;
        }
    } else { // 色十分
        while ($queue_sub->isEmpty() === false) {
            [$c_sub, $v_sub] = $queue_sub->dequeue();
            if($total_cnt < $k) {
                $ans += $v_sub;
                $total_cnt++;
            } else {
                echo $ans . PHP_EOL;
                exit;
            }
        }

        if($total_cnt < $k) {
            $ans += $v;
            $total_cnt++;
        } else {
            echo $ans . PHP_EOL;
            exit;
        }
    }
}

while ($queue_sub->isEmpty() === false) {
    [$c_sub, $v_sub] = $queue_sub->dequeue();
    if($total_cnt < $k) {
        $ans += $v_sub;
        $total_cnt++;
    } else {
        echo $ans . PHP_EOL;
        exit;
    }
}

echo $ans . PHP_EOL;




// TODO 20260606 TODO 末尾の色の処理が抜けている

