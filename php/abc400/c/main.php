<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$ans = 0;
for ($a = 1; $a <= 60; $a++) {
    $div = intdiv($n, 2 ** $a);
    $isq = gmp_intval(gmp_sqrt($div));

    // 奇数
    $ans += intdiv($isq + 1, 2);
}
echo $ans . PHP_EOL;

//// エラトステネス?
//
//$ans = gmp_init(0);
//for($a = 1; $a <= 400; $a++) {
//    $base = 2 ** $a;
//    if($base > $n) {
//        break;
//    }
//
////    $value = intval(sqrt($n / $base));
//    $value = gmp_intval(gmp_sqrt(gmp_div($n, $base)));
//    if(gmp_intval(gmp_mod($value, 2)) === 0) {
////        $ans += intdiv($value, 2);
//        $ans = gmp_add(gmp_div($value, 2), $ans);
//    } else {
////        $ans += intdiv($value, 2) + 1;
//        $ans = gmp_add(gmp_add(gmp_div($value, 2), $ans), 1);
//    }
//}
//echo gmp_strval($ans) . PHP_EOL;
//
//
//
//// 初期値
//$queue = new SplDoublyLinkedList();
//$dists= array_fill(0, $n, PHP_INT_MAX);
//$visiteds = array_fill(0, $n, false);
//
//$queue->push($start_node);
//$dists[$start_node] = 0;
//
//// 探索
//while ($queue->isEmpty() === false) {
//    $node = $queue->shift();
//
//    // 探索済み
//    if($visiteds[$node] === true) {
//        continue;
//    }
//    $visiteds[$node] = true;
//
//    // 隣接する頂点の探索
//    foreach ($graphs[$node] as $neighbor_node => $neighbor_dist) {
//        // コストの比較
//        if ($dists[$neighbor_node] <= $dists[$node] + $neighbor_dist) {
//            continue;
//        }
//
//        // 未探索
//        $dists[$neighbor_node] = $dists[$node] + $neighbor_dist;
//        // 0の場合
//        $queue->unshift($neighbor_node);
//        // 1の場合
//        $queue->push($neighbor_node);
//
//    }
//}
//
//
//$length = 0;
//for($i = 0; $i <= $n; $i++) {
//    if($s[$i] !== $t[$i]) {
//        $length++;
//    }
//}
//
//$dps = array_fill(0, strlen($s) + 1, array_fill(0, strlen($t) + 1, 0));
//for($i = 1; $i <= strlen($s); $i++) {
//    for($j = 1; $j <= strlen($t); $j++) {
//        if($s[$i - 1] === $t[$j - 1]) { // ""の比較はPHPの場合、ok
//            $dps[$i][$j] = max($dps[$i - 1][$j] + 1, $dps[$i][$j - 1] + 1, $dps[$i - 1][$j - 1]);
//        } else {
//            $dps[$i][$j] = max($dps[$i - 1][$j] + 1, $dps[$i][$j - 1] + 1, $dps[$i - 1][$j - 1] + 1);
//        }
//    }
//}
//
//echo $dps[strlen($s)][strlen($t)] . PHP_EOL;