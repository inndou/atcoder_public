<?php

////[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));


sort($as);

while ($stdin = trim(fgets(STDIN))) {
	[$b, $k] = explode(' ', $stdin);

    $ok = -10 ** 9;
    $ng = 10 ** 9;
    while ($ng - $ok > 1) { // TODO 自分の符号と反対の値の場合、距離に+1する必要がある
        $mid = intdiv($ok + $ng, 2);
        if (calcPosCnt($mid, $b) < $k) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }
    echo $ok . PHP_EOL;
}

function calcPosCnt($x, $b): int {
//    $x = 7; // TODO
    global $as;
    $right_target_pos = bisectRight($x + $b, $as) . PHP_EOL; // 3
//    echo $right_target_pos;
    $left_target_pos = bisectLeft(-$x + $b, $as) . PHP_EOL; // 3
//    echo $left_target_pos;
    return $right_target_pos - $left_target_pos;
}


function bisectRight($target, $array) {
    $ok = -1;
    $ng = count($array);
    while ($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if ($array[$mid] <= $target) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }
    return $ok + 1;
}

function bisectLeft($target, $array) {
    $ok = -1;
    $ng = count($array);
    while ($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if ($array[$mid] <= $target) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }
    return $ok + 1;
}






////[$n] = fscanf(STDIN, "%d");
//[$n, $q] = fscanf(STDIN, "%d %d");
//$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$bks = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$bks[] = explode(' ', $stdin);
//}
//
//sort($as);
//
//$a_num_dists = [];
//$count = 0;
//for($i = 0; $i < count($as); $i++){
//	$a_num_dists[$as[$i]] = $count;
//	$count++;
//}
//
//foreach($bks as $bk) {
//	[$b, $k] = $bk;
//
//	// 二分探索で$aの隙間を探す
//	$ok = -1;
//	$ng = $n;
//	while ($ng - $ok > 1) {
//		$mid = intdiv($ok + $ng, 2);
//		if (isset($as[$mid]) && $as[$mid] <= $b) {
//			$ok = $mid;
//		} else {
//			$ng = $mid;
//		}
//	}
//
//
//	// $bは$ok番目の$aの隙間に入る
//	$b = $ok;
//	// $bからみた距離による二分探索
//	$ok = -pow(10, 10) - 1;
//	$ng = pow(10, 10) + 1;
//	while ($ng - $ok > 1) {
//		$mid = intdiv($ok + $ng, 2);
//		$dist = $a_num_dists[$b] + $mid;
//		if ($dist < 0) {
//			$ng = $mid;
//		} else {
//			$ok = $mid;
//		}
//	}
//
//
//	// $bのnumを探す
//
//
//}
//$hoge = '';
//
//
