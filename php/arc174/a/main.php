<?php


function calcSubArrayMax(array $array): int {
    $array_number = count($array);

    // 累積和
    $cum_sums = array_fill(0, $array_number + 1, 0);
    for ($i = 0; $i < $array_number; $i++) {
        $cum_sums[$i + 1] = $cum_sums[$i] + $array[$i];
    }

    $sub_array_max = PHP_INT_MIN;
    $cum_sum_min_pre = 0;

    // 各区間での最大和を計算
    for ($stop = 0; $stop <= $array_number; $stop++) {
        // 累積和の差が各区間の最大・最小和
        $additional_max = $cum_sums[$stop] - $cum_sum_min_pre; // $stop自体は比較対象に含まない
        $sub_array_max = max($sub_array_max, $additional_max);
        // $cum_sum_min_preの更新
        $cum_sum_min_pre = min($cum_sum_min_pre, $cum_sums[$stop]);
    }

    return $sub_array_max;
}

// テスト
$testArray = [3, -2, 5, -1];
$testArray = [-10, 10, 20, 30, -20];
echo calcSubArrayMax($testArray);  // 例えばこの出力は 6 となる


exit();
////[$n] = fscanf(STDIN, "%d");
//[$n, $c] = fscanf(STDIN, "%d %d");
//$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
////$as = [];
////while ($stdin = trim(fgets(STDIN))) {
////	$as[] = explode(' ', $stdin);
////}
//
//// -10 10 20 30 -20

//function calc(array $as) {
//	$as_cur = [];
//	$plus_minus_pre = '';
//	$count = 0;
//	foreach($as as $a) {
//		if($a > 0) {
//			$plus_minus_cur = '+';
//		} else {
//			$plus_minus_cur = '-';
//		}
//
//		if($plus_minus_cur === $plus_minus_pre || $plus_minus_pre === '') {
//		} else {
//			$count++;
//		}
//		$as_cur[$count] ??= 0;
//		$as_cur[$count] += $a;
//
//		$plus_minus_pre = $plus_minus_cur;
//	}
//
//	return $as_cur;
//}
//
//$as_cur = calc($as);
//
//$hoge = '';
//

///**
// * @param string $min_or_max
// * @param array $array
// * @return int
// * @throws Exception
// */
//function calcSubArrayMinMax(string $min_or_max, array $array): int {
//	$array_number = count($array);
//
//	// 累積和
//	$cum_sums = array_fill(0, $array_number + 1, 0);
//	for ($i = 0; $i < $array_number; $i++) {
//		$cum_sums[$i + 1] = $cum_sums[$i] + $array[$i];
//	}
//
//	$sub_array_min_max = $min_or_max === 'max' ? PHP_INT_MIN : PHP_INT_MAX;
//	$cum_sum_min_max_pre = 0;
//
//	// 各区間での最大和を計算
//	for ($stop = 0; $stop <= $array_number; $stop++) {
//		// 累積和の差が各区間の最大・最小和
//		$additional_max = $cum_sums[$stop] - $cum_sum_min_max_pre; // $stop自体は比較対象に含まない
//		if($min_or_max === 'max') {
//			$sub_array_min_max = max($sub_array_min_max, $additional_max);
//			// $cum_sum_prefix_minの更新
//			$cum_sum_min_max_pre = min($cum_sum_min_max_pre, $cum_sums[$stop]);
//		} else if($min_or_max === 'min') {
//			$sub_array_min_max = min($sub_array_min_max, $additional_max);
//			// $cum_sum_prefix_minの更新
//			$cum_sum_min_max_pre = max($cum_sum_min_max_pre, $cum_sums[$stop]);
//		} else {
//			throw new Exception('Min_or_max must be min or max');
//		}
//	}
//
//	return $sub_array_min_max;
//}
//
//// テスト
//$testArray = [3, -2, 5, -1];
//echo calcSubArrayMinMax('max', $testArray);  // 例えばこの出力は 6 となる
//
//
//exit();
////[$n] = fscanf(STDIN, "%d");
//[$n, $c] = fscanf(STDIN, "%d %d");
//$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
////$as = [];
////while ($stdin = trim(fgets(STDIN))) {
////	$as[] = explode(' ', $stdin);
////}
//
//// -10 10 20 30 -20
//
//function calc(array $as) {
//	$as_cur = [];
//	$plus_minus_pre = '';
//	$count = 0;
//	foreach($as as $a) {
//		if($a > 0) {
//			$plus_minus_cur = '+';
//		} else {
//			$plus_minus_cur = '-';
//		}
//
//		if($plus_minus_cur === $plus_minus_pre || $plus_minus_pre === '') {
//		} else {
//			$count++;
//		}
//		$as_cur[$count] ??= 0;
//		$as_cur[$count] += $a;
//
//		$plus_minus_pre = $plus_minus_cur;
//	}
//
//	return $as_cur;
//}
//
//$as_cur = calc($as);
//
//$hoge = '';
//
