<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
$ws = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$ss = str_split($s);

// 並び替え
$tmps = [];
for($i = 0; $i < $n; $i++) {
	$tmps[] = [$ss[$i], $ws[$i]];
}
usort($tmps, function ($xs, $ys) {
	return $xs[1] - $ys[1];
});
$ss = [];
$ws = [];
for($i = 0; $i < $n; $i++) {
	$ss[] = $tmps[$i][0];
	$ws[] = $tmps[$i][1];
}

$dist_ls[0] = [0, 0];
$j = 0;
for($i = 1; $i < $n + 1; $i++) { // 累積和
	$dist_ls[$i][0] = $dist_ls[$i - 1][0] + $ss[$i + $j - 1];
	$dist_ls[$i][1] = $dist_ls[$i - 1][1] + 1 - $ss[$i + $j - 1];

	while (isset($ws[$i + $j]) && $ws[$i + $j - 1] === $ws[$i + $j]) { // 同じ値についてさらに累積
		$j++;
		$dist_ls[$i][0] = $dist_ls[$i][0] + $ss[$i + $j - 1];
		$dist_ls[$i][1] = $dist_ls[$i][1] + 1 - $ss[$i + $j - 1];
	}

	if(isset($ws[$i + $j]) === false) {
		break;
	}
}

$dist_rs[count($dist_ls) - 1] = [0, 0];
$j = 0;
for($i = count($dist_ls) - 1; $i >= 1; $i--) {
	$dist_rs[$i - 1][0] = $dist_rs[$i][0] + $ss[$i + $j - 1];
	$dist_rs[$i - 1][1] = $dist_rs[$i][1] + 1 - $ss[$i + $j - 1];

	while (isset($ws[$i + $j - 2]) && $ws[$i + $j - 2] === $ws[$i + $j - 1]) {
		$j--;
		$dist_rs[$i - 1][0] = $dist_rs[$i - 1][0] + $ss[$i + $j - 1];
		$dist_rs[$i - 1][1] = $dist_rs[$i - 1][1] + 1 - $ss[$i + $j - 1];
	}

	if(isset($ws[$i + $j - 2]) === false) {
		break;
	}
}

//var_dump($dist_ls);
//var_dump($dist_rs);

$ans = 0;
for($i = 0; $i < count($dist_ls); $i++) {
	$ans = max($dist_ls[$i][1] + $dist_rs[$i][0], $ans);
}
echo $ans . PHP_EOL;
