<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$ps = array_map('intval', explode(' ', trim(fgets(STDIN))));
$qs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$p_base = 0;
for($i = 1; $i <= $n; $i++) {
	// pの順番
	if($ps[0] === $i) {
		break;
	}
	$p_base += gmp_fact($n - 1);
}

$q_base = 0;
for($i = 1; $i <= $n; $i++) {
	// qの順番
	if($qs[0] === $i) {
		break;
	}
	$q_base += gmp_fact($n - 1);
}


$ans = countHouse([$ps[0] => true], $n, $p_base, implode('', $ps), false);
echo $ans . PHP_EOL;

$comp = false;
function hoge($digits, $n, $count, $ans) {
	global $comp;
	// 再帰完了条件
	if(implode('', array_keys($digits)) === $ans) {
		$comp = true;
		return $count;
	}
	if(count($digits) === $n) {
		return 1; // TODO どうする？
	}

	for($i = 1; $i <= $n; $i++) {
		if(isset($digits[$i])) {
			continue;
		}
		$digits[$i] = true;
		$count += countHouse($digits, $n, $count, $ans);

		if($comp === true) {
			return $count;
		}

		unset($digits[$i]);
	}
	return $count;
}



