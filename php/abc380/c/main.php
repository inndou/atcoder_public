<?php

[$n, $k] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$count1 = 0;
$countk = 0;
$dists = [];
for($i = 0; $i < $n;) {

	// jの初期値
	$j = $i;
	// 連続条件
    while($j < $n  && $s[$i] === $s[$j]) {
		$j++;
	}
    // 処理
	$dists[] = [$s[$i], $j - $i];
	if($s[$i] === '1') {
		$count1++;
	}
	if($count1 == $k - 1) {
		$countk = count($dists);
	}

    // jの更新
    $i = $j;
}

$tmp = $dists[$countk];
$dists[$countk] = $dists[$countk - 1];
$dists[$countk - 1] = $tmp;

$ans = '';
foreach ($dists as $dist_values ) {
	$num = $dist_values[1];
	$char = $dist_values[0];
	for($i = 0; $i < $num; $i++) {
		$ans .= $char;
	}
}
echo $ans . PHP_EOL;


