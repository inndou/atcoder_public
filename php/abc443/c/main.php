<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $t] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$queue = new SplQueue();
$queue->enqueue(0);
foreach($as as $a) {
    $queue->enqueue($a);
}


$ans = 0;
$close_time = -100; // 最初は必ずopen
$open_time = 0;
while($queue->isEmpty() === false) {
//    $is_close = true;
    while($queue->isEmpty() === false && $queue->bottom() <= $close_time + 100) { // close時
//        if($is_close === true) { // 開ける
//            $open_time = $queue->dequeue(); // 取り出す
//        } else {
            $queue->dequeue(); // 取り出す
//        }
//        $is_close = false;
    }
    $open_time = min($t, $close_time + 100);

    // open
    if($queue->isEmpty() === true) {
        $close_time = $t;
    } else {
        $close_time = $queue->dequeue(); // 閉じる
    }

    $ans += $close_time - $open_time;
}

if($close_time < $t - 100) {
    $ans += $t - $close_time - 100;
}


echo $ans . PHP_EOL;





