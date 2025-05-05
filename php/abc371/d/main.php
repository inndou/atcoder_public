<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$xs = array_map('intval', explode(' ', trim(fgets(STDIN))));
$ps = array_map('intval', explode(' ', trim(fgets(STDIN))));
[$q] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}



$l_cums[0] = [0, 0];
$l_cum_pre = 0;
for($i = 1; $i <= $n; $i++) {
   $l_cums[$i] = [$xs[$i - 1], $l_cum_pre + $ps[$i - 1]];
   $l_cum_pre += $ps[$i - 1];
}
var_dump($l_cums);

$x_reverseds = array_reverse($xs);
$p_reverseds = array_reverse($ps);
$r_cums[$n] = [0, 0];
$r_cum_pre = 0;
for($i = 1; $i <= $n; $i++) {
    $r_cums[$i] = [$x_reverseds[$i - 1], $r_cum_pre + $p_reverseds[$i - 1]];
    $r_cum_pre += $p_reverseds[$i - 1];
}
//usort($r_cums, function ($a, $b) {
//   return $a[0] - $b[0];
//});
//var_dump($r_cums);

for($i = 0; $i < $q; $i++) {
    $stdin = trim(fgets(STDIN));
	[$l, $r] = array_map('intval', explode(' ', $stdin));

    $left_index = bisecleft($l_cums, $l);
    $right_index = bisecleft($r_cums, $r);
    $hoge = '';



}



function bisecleft($as, $target) {
    $ok = -1;
    $ng = count($as);
    while ($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if ($as[$mid][0] < $target) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }
    $ok++;

    return $ok;
}













//// 度数分布の作成
//$p_dists = [];
//$p_dists[0] = 0;
//for($i = 0; $i < $n; $i++) {
//	$p_dists[$i + 1] = $p_dists[$i] + $ps[$i];
//}
//
//$x_trues = [];
//foreach($xs as $x) {
//	$x_trues[$x] = true;
//}
//
//// TODO 空白があるのが特徴
//for($i = 0; $i < $q; $i++) {
//	$lrs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//	[$l, $r] = $lrs;
//	// クエリ
//
//	$shift_xs_l_index = binarySearch($xs, $l);
//	$shift_xs_r_index = binarySearch($xs, $r);
//
//	if($shift_xs_r_index === $shift_xs_l_index) {
//		if(isset($x_trues[$l]) === true) {
//			echo $ps[$shift_xs_l_index] . PHP_EOL;
////			$shift_xs_l_index = $shift_xs_l_index < 0 ? 0 : $shift_xs_l_index;
//		} else {
//			echo 0 . PHP_EOL;
//		}
//	} else {
//		if(isset($x_trues[$l]) === true) {
//			$shift_xs_l_index = $shift_xs_l_index < 0 ? 0 : $shift_xs_l_index;
//			echo $p_dists[$shift_xs_r_index + 1] - $p_dists[$shift_xs_l_index] . PHP_EOL;
//		} else {
//			echo $p_dists[$shift_xs_r_index + 1] - $p_dists[$shift_xs_l_index + 1] . PHP_EOL;
//		}
//
//	}
//}
//
//
//function binarySearch($xs, $target): int {
//	$ok = -1;
//	$ng = count($xs);
//	while($ng - $ok > 1) {
//		$mid = intdiv($ok + $ng, 2);
//		if($xs[$mid] <= $target) {
//			$ok = $mid;
//		} else {
//			$ng = $mid;
//		}
//	}
//
//	return $ok;
//}
//
