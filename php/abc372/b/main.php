<?php

[$m] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$a = [];
if($m % 3 === 1) {
	$a[] = 0;
} else if($m % 3 === 2) {
	$a[] = 0;
	$a[] = 0;
}

$num = $m;
for($i = 10; $i >= 1; $i--) {
	$s = intdiv($num, pow(3, $i));
	$num = $num % pow(3, $i);
	for ($j = 0; $j < $s; $j++) {
		$a[] = $i;
	}
}

echo count($a) . PHP_EOL;
echo implode(' ', $a) . PHP_EOL;
