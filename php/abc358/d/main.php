<?php

//[$n] = fscanf(STDIN, "%d %d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
$bs = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}



// 貪欲法
$queue = new SplPriorityQueue();
foreach($as as $price) {
	$queue->insert(-$price, -$price);
}
sort($bs, SORT_NUMERIC);

$ans = 0;
foreach($bs as $b) {
//	cf. 数が少ないものから取り出す
	$price = 0;
	while ($queue->isEmpty() === false) {
		$price_tmp = -$queue->extract();
		if($price_tmp >= $b) {
			$price = $price_tmp; // $queue->isEmpty()で抜け出す場合に値を渡さないようにする
			break;
		}
	}

    // ループ外で判定した場合、$ansが計算されてしまうのでここで判定
    if($price === 0){
		echo -1 . PHP_EOL;
        exit;
    }

	$ans += $price;
}

echo $ans . PHP_EOL;





//// 二分探索
//sort($as, SORT_NUMERIC);
//sort($bs, SORT_NUMERIC);
//
//$ans = 0;
//$ng_start = -1;
//for($i = 0; $i < $m; $i++) {
//	$target = $bs[$i];
//
//	$ng = $ng_start;
//	$ok = $n;
//	while ($ok - $ng > 1) {
//		$mid = intdiv($ok + $ng, 2);
//		if($as[$mid] >= $target) {
//			$ok = $mid;
//		} else {
//			$ng = $mid;
//		}
//	}
//
//	if($ok === -1 || $ok === $n) {
//		echo '-1' . PHP_EOL;
//		exit;
//	}
//	$ans += $as[$ok];
//	$ng_start = $ok;
//}
//
//echo $ans . PHP_EOL;
