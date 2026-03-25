<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $a, $b, $c] = fscanf(STDIN, "%d %d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$costs = [];
while ($stdin = trim(fgets(STDIN))) {
	$costs[] = array_map('intval', explode(' ', $stdin));
}

$queue = new SplPriorityQueue();
// node, dist, is_train
$queue->insert([0, 0, 0], 0);
$visiteds = array_fill(0, $n, array_fill(0, 2, false));
//$visiteds[0][0] = true;
$dists = array_fill(0, $n, array_fill(0, 2, PHP_INT_MAX));
$dists[0][0] = 0;
//$dists[0][0] = 0;

while ($queue->isEmpty() === false) {
    [$node, $dist, $is_train] = $queue->extract();

    if ($visiteds[$node][$is_train] === true) {
        continue;
    }
    $visiteds[$node][$is_train] = true;

    for ($neighbourNode = 0; $neighbourNode < $n; $neighbourNode++) {
        if ($node === $neighbourNode) {
            continue;
        }

        // 電車にのる
        $dist_new = $dist + $costs[$node][$neighbourNode] * $b + $c;
        if ($dists[$neighbourNode][1] > $dist_new) {
            $queue->insert([$neighbourNode, $dist_new, 1], -$dist_new);
            $dists[$neighbourNode][1] = $dist_new;
        }
        if ($is_train === 0) {
            // 電車にのらない
            $dist_new = $dist + $costs[$node][$neighbourNode] * $a;
            if ($dists[$neighbourNode][0] > $dist_new) {
                $queue->insert([$neighbourNode, $dist_new, 0], -$dist_new);
                $dists[$neighbourNode][0] = $dist_new;
            }
        }

    }
}

echo min($dists[$n - 1][1], $dists[$n - 1][0]) . PHP_EOL;






















//$neighbor_dists = array_fill(0, 2, array_fill(0, $n, PHP_INT_MAX));
//$neighbor_dists[0][0] = 0;
//$neighbor_dists[1][0] = 0;
//$visiteds = array_fill(0, 2, array_fill(0, $n, false));
//$queue = new SplPriorityQueue();
//$queue->insert([0, 0], 0);
//$queue->insert([1, 0], 0);
//
//
//while ($queue->isEmpty() === false) {
//    [$is_using_train, $node] = $queue->extract();
//    $dist = $neighbor_dists[$is_using_train][$node];
//
//    // 訪問済み
//    if($visiteds[$is_using_train][$node] === true) {
//        continue;
//    }
//    $visiteds[$is_using_train][$node] = true;
//
//    foreach ($costs[$node] as $neighbor_node => $cost) {
//        // 同一
//        if ($node === $neighbor_node) {
//            continue;
//        }
//
//        // 電車乗り換え
//        $dist_not_using_train = $dist + $costs[$node][$neighbor_node] * $a;
//        $dist_using_train = $dist + $costs[$node][$neighbor_node] * $b + $c;
//        if ($is_using_train === 0) {
//            if($neighbor_dists[0][$neighbor_node] > $dist_not_using_train) {
//                $neighbor_dists[0][$neighbor_node] = $dist_not_using_train;
//                $queue->insert([0, $neighbor_node], -($dist_not_using_train)); // 乗り換えずに移動
//            }
//            if($neighbor_dists[1][$neighbor_node] > $dist_using_train) {
//                $neighbor_dists[1][$neighbor_node] = $dist_using_train;
//                $queue->insert([1, $neighbor_node], -($dist_using_train)); // 乗り換えて移動
//            }
//        } else {
//            if($neighbor_dists[1][$neighbor_node] > $dist_using_train) {
//                $neighbor_dists[1][$neighbor_node] = $dist_using_train;
//                $queue->insert([1, $neighbor_node], -($dist_using_train)); // 乗り換えて移動
//            }
//        }
//    }
//}
//
//echo min($neighbor_dists[0][$n - 1], $neighbor_dists[1][$n - 1]) . PHP_EOL;




// TODO 20250818 とけたが時間が掛かりすぎ(2頂点ダイクストラ。頂点倍化)
//   - + dpに近い考え

