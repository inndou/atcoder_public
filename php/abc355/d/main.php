<?php

[$n] = fscanf(STDIN, "%d");
//$lns = [];
$dists = [];
while ([$l, $r] = fscanf(STDIN, "%d %d")) {
//	$lns[] = [$l, $r];
    $dists[$l]['l'] ??= 0;
    $dists[$l]['l'] += 1;
    $dists[$r]['r'] ??= 0;
    $dists[$r]['r'] += 1;
}

ksort($dists);

$cover_count = 0;
$ans = 0;
foreach ($dists as $pos => $lrs) {
    // 追加(先に行う)
    if(isset($lrs['l']) === true) {
        // 追加の場合のみカウント
        $ans = gmp_add($cover_count, $ans); // もともとある他のカバーのカウント
        $cover_count = gmp_add($lrs['l'], $cover_count);
        $ans = gmp_add(gmp_div(gmp_mul($lrs['l'], ($lrs['l'] - 1)), 2), $ans); // 同時に追加する他のカバーのカウント
    }

    // 削除
    if(isset($lrs['r']) === true) {
        $cover_count = gmp_sub($cover_count, $lrs['r']);
    }
}

echo gmp_strval($ans) . PHP_EOL;






//$map_starts = [];
//$map_ends = [];
//foreach ($lns as $key => $ln_values) {
//	$map_starts[$ln_values[0]][] = $key;
//	$map_ends[$ln_values[1]][] = $key;
//}
//
//$exists = [];
//$max = 500000;
//$ans = 0;
//for($i = 0; $i < $max; $i++) {
//	// 開始
//	if(isset($map_starts[$i]) === true) {
//		foreach ($map_starts[$i] as $start_key) {
//			$exist_cur = count($exists);
//			$exists[$start_key] = true;
//			$ans += $exist_cur;
//		}
//	}
//
//	// 停止
//	if(isset($map_ends[$i]) === true) {
//		foreach ($map_ends[$i] as $end_key) {
//			unset($exists[$end_key]);
//		}
//	}
//}
//echo $ans . PHP_EOL;


