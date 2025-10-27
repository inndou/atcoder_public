<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$end = 0;
$strs = [];
$str_len = 0;
$str_len_max = PHP_INT_MIN;
for($start = 0; $start < $n; $start += 2) { // 偶数
    $end = calcPosCnt($start, $end);
}

$end = 1;
$strs = [];
$str_len = 0;
for($start = 1; $start < $n; $start += 2) { // 偶数
    $end = calcPosCnt($start, $end);
}

if($str_len_max === PHP_INT_MIN) {
    echo 0 . PHP_EOL;
    exit;
}
echo $str_len_max . PHP_EOL;


function calc($start, $end) {
    global $n, $maps, $strs, $str_len, $str_len_max;
    while ($end + 1 < $n && $maps[$end] == $maps[$end + 1] && isset($strs[$maps[$end]]) === false) {
        $strs[$maps[$end]] = true;
//        $str_len += strlen($as[$end]) * 2;
        $str_len += 2;

        // 更新
        $end += 2;
    }

    if($end - $start > 0) {
        unset($strs[$maps[$start]]);
        $str_len_max = max($str_len_max, $str_len);
        $str_len -= 2;
    } else {
        $end += 2;
    }

    return $end;
}


//$n = count($as); // デバッグ用
//$ans = 0;
//$end = 0;
//$array = [];
//for($start = 0; $start < $n; $start++) {
//	// 連続した丁度2個の文字があったら尺取り
//
//	if(count($array) > 0) {
//		array_pop($array);
//		array_pop($array);
//	} else {
//		$array = [];
//	}
//	$dists = [];
//	$has_ans = false;
//	while ($end < $n && isset($as[$end + 1]) === true && $as[$end] === $as[$end + 1]) {
//		$dists[$as[$end]] ??= 0;
//		if($dists[$as[$end]] >= 1) { // 1度あったら終了
//			break;
//		}
//
//		array_push($array, $as[$end]);
//		array_push($array, $as[$end + 1]);
//		$dists[$as[$end]]++;
//		$end += 2;
//		$has_ans = true;
//	}
//
//	if ($end - $start > 0) {
//		$ans = max(count($array), $ans);
//		$end--;
//	} else {
//		// 開始と完了が同じ場合は完了を進める
//		$end++;
//	}
//}
//
//echo $ans . PHP_EOL;
//
//
//
//
//
//
//
//
//
//function is1122(array $as): bool {
//	// even
//	if(count($as) % 2 !== 0) {
//		return false;
//	}
//
//	// 11223344
//	$dists = [];
//	for($i = 0; $i < count($as); $i += 2) {
//		if($as[$i] !==  $as[$i + 1]) {
//			return false;
//		}
//		$dists[$as[$i]] ??= 0;
//		$dists[$as[$i]]++;
//	}
//
//	foreach($dists as $key => $value) {
//		if($value !== 2) {
//			return false;
//		}
//	}
//
//	return true;
//}
