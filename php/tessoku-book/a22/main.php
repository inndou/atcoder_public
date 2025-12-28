<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dps = array_fill(0, $n, PHP_INT_MIN);
$dps[0] = 0;
for($i = 0; $i < $n - 1; $i++){
    $a = $as[$i] - 1;
    $b = $bs[$i] - 1;
    $dps[$a] = max($dps[$a], $dps[$i] + 100);
    $dps[$b] = max($dps[$b], $dps[$i] + 150);
}
//print_r($dps);
echo ($dps[$n - 1]) . PHP_EOL;



