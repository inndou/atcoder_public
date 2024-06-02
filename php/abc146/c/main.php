<?php

// [$n] = fscanf(STDIN, "%d %d");
 [$a, $b, $x] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ok = -1;
$ng = pow(10, 9) + 1;
while ($ng - $ok > 1) {
	$mid = intdiv(($ok + $ng), 2);
	if ($a * $mid + $b * ($mid === 0 ? 0: strlen((string)$mid)) <= $x) {
		$ok = $mid;
	} else {
		$ng = $mid;
	}
}

echo $ok . PHP_EOL;

