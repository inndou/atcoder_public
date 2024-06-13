<?php

[$n] = fscanf(STDIN, "%d");
$p = trim(fgets(STDIN));
$ps = explode(' ' ,$p);

$p_sum_max = array_sum($ps);

$exists = array_fill(0, $n + 1, array_fill(0, $p_sum_max + 1, false));
$exists[0][0] = true;

for($i = 1; $i <= $n; $i++){

	$score_cur = $ps[$i - 1];

	for($j = 0; $j <= $p_sum_max; $j++){ // 今回の特典の合計
		if($j - $score_cur >= 0 && $exists[$i - 1][$j - $score_cur] === true) {
			// 追加
			$exists[$i][$j] = true;

			// 追加なし
			$exists[$i][$j - $score_cur] = true;
		}
	}
}

$ans = 0;
foreach ($exists[$n] as $done) {
	if($done === true) {
		$ans += 1;
	}
}
echo $ans. PHP_EOL;





//[$n] = fscanf(STDIN, "%d");
//$ps = explode(' ', trim(fgets(STDIN)));
//
//// 0始まりにしている
//$ps = array_merge([0], array_map('intval', $ps));
//
//// $psの合計
//$p_sum = array_sum($ps);
//
//// exist[i][s]: i までの問題で得点合計を s にできる
//$key_score_bool = [];
//for ($i = 0; $i <= $n; $i++) {
//	$key_score_bool[$i] = array_fill(0, $p_sum + 1, false);
//}
//
//// 初期条件
//$key_score_bool[0][0] = true;
//
//// i が小さい順に exist の値を求めていく
//for ($i = 1; $i <= $n; $i++) {
//	$score_cur = $ps[$i];
//	for ($score_prev = 0; $score_prev <= $p_sum; $score_prev++) {
//		// 解かない場合
//		if ($key_score_bool[$i - 1][$score_prev]) {
//			$key_score_bool[$i][$score_prev] = true;
//		}
//		// 解く場合(一つ前のスコアを計算)
//		if ($score_prev >= $score_cur && $key_score_bool[$i - 1][$score_prev - $score_cur]) {
//			$key_score_bool[$i][$score_prev] = true;
//		}
//	}
//}
//
//// 答えは exist[$N][$s] の中で true になっている $s の個数
//$ans = 0;
//for ($score_prev = 0; $score_prev <= $p_sum; $score_prev++) {
//	if ($key_score_bool[$n][$score_prev]) {
//		$ans++;
//	}
//}
//
//echo $ans . PHP_EOL;






//$score_bools[0] = true;
//
//for($i = 0; $i < $n; $i++) {
//    $score_cur = $ps[$i];
//
//    foreach($score_bools as $score_prev => $bool) {
//        $score_bools[$score_cur + $score_prev] = true;
//    }
//}
//
//echo count($score_bools);



// $points[0] = [];
//
// for($i = 1; $i <= $n; $i++) {
// 	// 今回はいる
// 	if(count($points[$i - 1]) === 0) {
// 		$point_ins[$ps[$i - 1]] = true;
// 		$point_outs[0] = true;
// 	} else {
// 		foreach ($points[$i - 1] as $point => $bool) {
// 			$point_ins[$point + (int)$ps[$i - 1]] = true;
// 		}
//
// 		// 今回はいらない
// 		$point_outs = $points[$i - 1];
// 	}
//
// 	$points[$i] = $point_ins + $point_outs;
// }
//
// echo count(end($points)) . PHP_EOL;
