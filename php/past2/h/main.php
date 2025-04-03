<?php


// TODO $y:$xで解いている。あり
[$n, $m] = fscanf(STDIN, "%d %d");
$maps = [];
while ($a = trim(fgets(STDIN))) {
	$as = str_split($a);
	for($i = 0; $i < count($as); $i++) {
		if($as[$i] === 'S') {
			$as[$i] = '0';
		}
		if($as[$i] === 'G') {
			$as[$i] = '10';
		}
	}
	$maps[] = $as;
}

$max = 10000; // TODO どうする？

$dists[-1][':'] = 0;

for($i = 0; $i <= 10; $i++) { // 今回の番号
	if(isset($dists[$i - 1]) === false) {
		echo -1 . PHP_EOL;
		exit;
	}
	$cord_prevs = $dists[$i - 1];
	foreach($cord_prevs as $cord_prev => $dist_total_prev) { // 前回の座標
		for ($y = 0; $y < $n; $y++) { // 今回の距離
			for ($x = 0; $x < $m; $x++) { // 今回の距離
				$key_cur = $maps[$y][$x];
				if($i != $key_cur) { // 順番が一致
					continue;
				}
				if($i == 0) { // 初回
					$cord_cur = "$y:$x";
					$dists[$i][$cord_cur] = 0;
					continue 3;
				}

				[$y_prev, $x_prev] = explode(':', $cord_prev);
				$dist_plus_cur = abs($x_prev - $x) + abs($y_prev - $y);

				$cord_cur = "$y:$x";
				if(isset($dists[$i][$cord_cur]) === true) {
					$dists[$i][$cord_cur] = min($dists[$i][$cord_cur], $dist_total_prev + $dist_plus_cur);
				} else {
					$dists[$i][$cord_cur] = $dist_total_prev + $dist_plus_cur;
				}
			}
		}
	}
}

echo reset($dists[10]) . PHP_EOL;



















//[$n, $m] = fscanf(STDIN, "%d %d");
//
//$maps = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as = str_split($stdin);
//	$as_tmps = [];
//	foreach ($as as $a) {
//		if($a === 'S') {
//			$as_tmps[] = 0;
//		} else if($a === 'G') {
//			$as_tmps[] = 10;
//		} else {
//			$as_tmps[] = (int)$a;
//		}
//	}
//
//	$maps[] = $as_tmps;
//}
//
//
//
//$map_vs = [];
//$count = 1;
//foreach($maps as $y => $map_values) {
//	foreach ($map_values as $x => $value) {
//		$map_vs[$count] = ['next' => $value, 'xy' => [$y, $x]];
//		$count++;
//	}
//}
//
//$graphs = [];
//foreach($map_vs as $key => $map_v_values) {
//	$next = $map_v_values['next'];
//	$graphs[$next - 1][] = $key;
//}
//
//$memos = [];
//ksort($graphs);
//foreach ($graphs as $key => $values) {
//	if ($key == -1) {
//		$key_prev = $graphs[$key][0];
//		$pos_prev = $map_vs[$key_prev]['xy'];
//
//		$weight = 0;
//		$memos[$key_prev] = 0;
//		continue;
//	}
//
//	foreach ($values as $value) {
//		$pos_cur = $map_vs[$value]['xy'];
//		$weight = abs($pos_cur[0] - $pos_prev[0]) + abs($pos_cur[1] - $pos_prev[1]); // マンハッタン距離
//		if(isset($memos[$value]) === true) {
//			$memos[$value] = min($memos[$value], $memos[$key_prev] + $weight);
//		} else {
//			$memos[$value] = $memos[$key_prev] + $weight;
//		}
//	}
//
//	$key_prev = $key + 1;
//	$pos_prev = $map_vs[$key_prev]['xy']; // TODO この部分は一つではない
//}
//
//$hoge = '';








































//[$n, $m] = fscanf(STDIN, "%d %d");
//
//$maps = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$maps[] = str_split($stdin);
//}
//
//$costs = [];
//$starts = []; // 実際は初期値は使用されない
//$goals = [];
//$ans = PHP_INT_MAX;
//for($i = 0; $i <= 10; $i++) {
//	foreach ($maps as $y => $map_values) {
//		foreach ($map_values as $x => $value ){
//			if ($i === 0 && $value === 'S') {
//				$start_nexts[] = [$y, $x];
//				$costs[$y][$x] = 0;
//				break 2;
//			}
//
//			if ($value === (string)$i || ($i === 10 && $value === 'G')) {
//				foreach($starts as $start_values) {
//					$start_y = $start_values[0];
//					$start_x = $start_values[1];
//					$manhattan_distance = abs($start_y - $y) + abs($start_x - $x);
//					if(isset($costs[$y][$x])  === true) {
//						$costs[$y][$x] = min($costs[$y][$x], $costs[$start_values[0]][$start_values[1]] + $manhattan_distance);
//					} else {
//						$costs[$y][$x] = $costs[$start_values[0]][$start_values[1]] + $manhattan_distance;
//						$start_nexts[] = [$y, $x]; // 初回のみ
//					}
//				}
//
//				if($value === 'G') {
//					$goals[] = [$y, $x];
//				}
//			}
//		}
//	}
//
//	$starts = $start_nexts;
//	$start_nexts = [];
//}
//
//if(isset($costs[$goals[0][0]][$goals[0][1]])=== true) {
//	echo $costs[$goals[0][0]][$goals[0][1]] . PHP_EOL;
//} else {
//	echo '-1' . PHP_EOL;
//}







