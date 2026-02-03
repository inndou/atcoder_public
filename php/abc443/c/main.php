<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $stop_time] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$queue = new SplPriorityQueue();
for($i = 0; $i < $n; $i++) {
    $queue->insert([$as[$i], 'close'], -$as[$i]);
}

$close_time = 0;
$open_time = 0;
$is_close = false;
$ans = 0;
while($queue->isEmpty() === false) {
    [$time, $action] = $queue->extract();
    if($action === 'close') {
        if ($is_close === true) {
            // pass
        } else {
            $is_close = true;
            $ans += $time - $open_time;
            $close_time = $time;
            $inset_time = min($stop_time, $time + 100);
            $queue->insert([$inset_time, 'open'], -$inset_time);
        }
    } else if($action === 'open') {
        $is_close = false;
        $open_time = $time;
    }
}
$ans += $stop_time - $open_time;
echo $ans . PHP_EOL;




//$close_sum = 0; $close_time = -100;
//for($i = 0; $i < $n; $i++) {
//    $a = $as[$i];
//    if($a >= $close_time + 100) {
//        $close_sum += min(100, $t - $a);
//        $close_time = $a;
//    }
//}
//echo $t - $close_sum . PHP_EOL;



//$queue = new SplQueue();
//$queue->enqueue(0);
//foreach($as as $a) {
//    $queue->enqueue($a);
//}
//
//
//$ans = 0;
//$close_time = -100; // 最初は必ずopen
//$open_time = 0;
//while($queue->isEmpty() === false) {
////    $is_close = true;
//    while($queue->isEmpty() === false && $queue->bottom() <= $close_time + 100) { // close時
////        if($is_close === true) { // 開ける
////            $open_time = $queue->dequeue(); // 取り出す
////        } else {
//            $queue->dequeue(); // 取り出す
////        }
////        $is_close = false;
//    }
//    $open_time = min($t, $close_time + 100);
//
//    // open
//    if($queue->isEmpty() === true) {
//        $close_time = $t;
//    } else {
//        $close_time = $queue->dequeue(); // 閉じる
//    }
//
//    $ans += $close_time - $open_time;
//}
//
//if($close_time < $t - 100) {
//    $ans += $t - $close_time - 100;
//}
//
//
//echo $ans . PHP_EOL;


// TODO 20260203 閉じてる時間は100で一定なので扱いやすい for
//   TODO C++の順序付き集合(BITの場合、困難) でイベントを差し込む
//   TODO $heap でイベントを差し込む
//   TODO $queue(本番採用) は 実装の中でも複雑な方法





