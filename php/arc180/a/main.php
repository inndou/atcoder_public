<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ss = str_split($s);
$s_before = '';
$ans = 1;
$diff_count = 0;
$has_same = false;
for ($i = 0; $i < $n; $i++) {
	if($s_before === $ss[$i]) {
		// 清算処理
		$ans = ($ans * (intdiv($diff_count, 2) + 1)) % (pow(10, 9) + 7) ;
		$diff_count = 0;
		$has_same = true;
	} else {
		if($i !== 0) {
			$diff_count++;
		}
	}
	$s_before = $ss[$i];
}

if($has_same === true) {
	$ans = ($ans * (intdiv($diff_count, 2) + 1)) % (pow(10, 9) + 7);
} else {
	$ans = ($ans * (intdiv($diff_count - 1, 2) + 1)) % (pow(10, 9) + 7);
}
echo $ans . PHP_EOL;


