<?php

[$n, $m, $k] = fscanf(STDIN, "%d %d %d");


$maps = array_fill(0, $n, 0);

$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = explode(' ', $stdin);
}

$possibles = array_fill(0, $n, 0);
// まずは0のみを考える
foreach ($maps as $map_values) {
	$c = array_shift($map_values);
	$r = array_pop($map_values);
	$as = $map_values;
	if($r === 'o') {
		$tmp = range(0, $n - 1);
		foreach ($as as $key => $a) {
			unset($tmp[$a - 1]);
		}

		// 残ったものは可能性が0
		foreach ($tmp as $tmp_value) {
			if(isset($possibles[$tmp_value]) === true) {
				unset($possibles[$tmp_value]);
			}
		}
	}
}


// まずはxのみを考える
$confirms = [];
foreach ($maps as $map_values) {
	$c = array_shift($map_values);
	$r = array_pop($map_values);
	$as = $map_values;
	if($r === 'x') {
		// あるものを除く
		$dist_tmps = $possibles;
		foreach ($as as $key => $a) {
			if(isset($dist_tmps[$a - 1]) === true) {
				unset($dist_tmps[$a - 1]);
			}
		}

		if(count($dist_tmps) === 1) {
			$confirm = key($dist_tmps);

			$confirms[] = $confirm;
			if(isset($possibles[$confirm]) === true) {
				unset($possibles[$confirm]);
			}
		}
	}
}


$confirm_count = count($confirms);
$possible_count = count($possibles);

if($possible_count < $k - $confirm_count) {
	echo 0 . PHP_EOL;
	exit;
}
$p_fact = gmp_fact($possible_count);
$n_fact = gmp_fact($k - $confirm_count);
$n_p_fact = gmp_fact($possible_count - ($k - $confirm_count));
$ans = gmp_div($p_fact, gmp_mul($n_fact, $n_p_fact));

echo $ans . PHP_EOL;







































$hoge = '';






