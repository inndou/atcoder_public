<?php

[$k] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$cs = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$max = 0;
for($i = 0; $i < 26; $i++) {
	if($i !== 0) {
		$max++;
	}
}

$mod = 998244353;
$ans = gmp_intval(gmp_fact(min($max, $k)));
for($i = 0; $i < 26; $i++) {
	$ans /= gmp_intval(gmp_fact($cs[$i]));
}

echo $ans . PHP_EOL;


