<?php
[$n] = fscanf(STDIN, "%d");

$abs = [];
while ([$a, $b] = fscanf(STDIN, "%d %d")) {
    $abs[$a][] = $b;
}
ksort($abs);

$ans = 0;
$queue = new SplPriorityQueue();
for($i = 1; $i <= $n; $i++) {
    $start = $i;
    if (isset($abs[$start]) === true) {
        foreach($abs[$start] as $point) {
            $queue->insert($point, $point);
        }
    }

    $ans += $queue->extract();
    echo $ans . PHP_EOL;
}




















//$queue = new SplPriorityQueue();
//$ans = 0;
//// TODO 隙間が空いている場合がネックになる
//foreach($abs as $a => $bs) { // 1日単位
//    foreach($bs as $b) { // 1日単位のタスク
//        $queue->insert($b, $b);
//    }
//
//    // 1日毎に出力
//    $point = $queue->extract();
//    $ans += $point;
//    echo $ans . PHP_EOL;
//}
//
//// 残ったものを出力
//while ($queue->isEmpty() === false) {
//    $point = $queue->extract();
//    $ans += $point;
//    echo $ans . PHP_EOL;
//}













































//// X[d]: d 日目から実行可能になるタスクのポイントを集めた配列
//$x = array_fill(0, $n, []);
//
//for ($i = 0; $i < $n; $i++) {
//    fscanf(STDIN, "%d %d", $a, $b);
//    $x[$a - 1][] = $b;
//}
//
//$cnt = array_fill(0, 101, 0);
//$ans = 0;
//
//for ($d = 0; $d < $n; $d++) {
//    // d 日目から実行可能になるタスクを cnt に追加する
//    foreach ($x[$d] as $b) {
//        $cnt[$b]++;
//    }
//
//    // cnt[b] > 0 である最大の b を探して加算する
//    for ($b = 100; $b > 0; $b--) {
//        if ($cnt[$b] > 0) {
//            $ans += $b;
//            $cnt[$b]--;
//            break;
//        }
//    }
//
//    echo $ans . PHP_EOL;
//}
//?>
