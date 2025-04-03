<?php

[$n, $m] = fscanf(STDIN, "%d %d");

$XYZS = [];
for($i = 0; $i < $n; $i++) {
	[$X, $Y, $Z] = fscanf(STDIN, "%d %d %d");
	$XYZS[] = [$X, $Y, $Z];
}
$xyzs = [];
for($i = 0; $i < $m; $i++) {
	[$x, $y, $z] = fscanf(STDIN, "%d %d %d");
	$xyzs[] = [$x, $y, $z];
}

// 小さい等相互間の距離を作成
$dist_smalls = [];
for($i = 0; $i < $m; $i++) {
	for ($j = 0; $j < $m; $j++) {
		$from = $xyzs[$i];
		$to = $xyzs[$j];

		// ユークリッド距離
		$base_dist = abs($from[0] - $to[0]) + abs($from[1] - $to[1]);
		if($from[2] !== $to[2]) { // 別色
			$base_dist *= 10;
		}
		$dist_smalls[$i][$j] = $base_dist;
	}
}


$costs = [];
for($i = 0; $i < $n; $i++) {
	for($j = 0; $j < $n; $j++) {
		$from = $XYZS[$i];
		$to = $XYZS[$j];

		for($k = 0; $k < $m; $k++) { // 小さい塔
			$from = $xyzs[$i];
			$to = $xyzs[$j];

			// ユークリッド距離
			$base_dist = abs($from[0] - $to[0]) + abs($from[1] - $to[1]);
			if($from[2] !== $to[2]) { // 別色
				$base_dist *= 10;
			}
			$dist_smalls[$i][$j] = $base_dist;

		}
		// ワーシャルフロイド
	}
}






// フィニッシュはプリム法