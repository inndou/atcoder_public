<?php

[$n, $q] = fscanf(STDIN, "%d %d");
$rs = array_map('intval', explode(' ', trim(fgets(STDIN))));


sort($rs);

$cums = array_fill(0, $n + 1, 0);
for($i = 1; $i <= $n; $i++) {
    $cums[$i] = $cums[$i - 1] + $rs[$i - 1];
}

//var_dump($cums);

while ($stdin = trim(fgets(STDIN))) {
	$query = (int)$stdin;

    $ok = -1;
    $ng = count($cums);
    while ($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if($cums[$mid] <= $query) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }
    echo $ok . PHP_EOL;
}


//bisec_left


//// 累積和の作成
//sort($rs);
//
//$cum_sums[0] = 0;
//for($i = 1; $i <= $n; $i++) {
//	$cum_sums[$i] = $cum_sums[$i - 1] + $rs[$i - 1];
//}
//
//
//while ($stdin = trim(fgets(STDIN))) {
//	$query = (int)$stdin;
//
//	// 2分探索
//	$ok = -1;
//	$ng = $n + 1;
//	while ($ng - $ok > 1) {
//		$mid = intdiv($ok + $ng, 2);
//		if ($cum_sums[$mid] <= $query) {
//			$ok = $mid;
//		} else {
//			$ng = $mid;
//		}
//	}
//
//	echo $ok . PHP_EOL;
//}
//
//
