<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

// /の位置を特定
$ans = 0;
for($i = 0; $i < strlen($s); $i++) {
	$max = 0;
	$j = 1;
	if($s[$i] === '/') {
		$max = 1;
		while (true) {
			if (
				isset($s[$i - $j]) && $s[$i - $j] === '1'
				&& isset($s[$i + $j]) && $s[$i + $j] === '2'
			) {
				$max += 2;
			} else {
				break;
			}
			$j++;
		}
	}
	$ans = max($ans, $max);
}

echo $ans . PHP_EOL;

















function is1122(string $s): bool {
	$ss = explode('/', $s);
	if(count($ss) !== 2) {
		return false;
	}

	if($ss[0] === '' && $ss[1] === '') {
		return true;
	}

	if(preg_match('/^1+$/', $ss[0]) && preg_match('/^2+$/', $ss[1])) {
		if(strlen($ss[0]) === strlen($ss[1])) {
			return true;
		}
	}

	return false;
}