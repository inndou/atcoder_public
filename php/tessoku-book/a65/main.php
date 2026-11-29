<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$as = array_map(fn($x) => $x - 1, $as);
//print_r($as);

$dps = array_fill(0, $n, 0);
for($i = $n - 1; $i > 0; $i--) {
    $a = $as[$i - 1];
    $dps[$a] += $dps[$i] + 1;
}
echo implode(' ', $dps) . PHP_EOL;
