<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

sort($as);

$ok = -1;
$ng = $m + 1;

while($ng - $ok > 1) {
	$x = intdiv($ok + $ng, 2);

	$sum = 0;
	foreach($as as $a) {
		$sum += min($a, $x);
	}
	if($sum <= $m) {
		$result = true;
	} else {
		$result = false;
	}

	if ($result) {
		$ok = $x;
	} else {
		$ng = $x;
	}
}

if($ok >= $m) {
	echo 'infinite' . PHP_EOL;
} else {
	echo $ok . PHP_EOL;
}
