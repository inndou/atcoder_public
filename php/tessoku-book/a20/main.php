<?php

[$s] = fscanf(STDIN, "%s");
[$t] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dps = array_fill(0, strlen($s) + 1, array_fill(0, strlen($t) + 1, 0));
for($i = 1; $i <= strlen($s); $i++) {
    for($j = 1; $j <= strlen($t); $j++) {
        if($s[$i - 1] === $t[$j - 1]) {
            $dps[$i][$j] = max($dps[$i - 1][$j], $dps[$i][$j - 1], $dps[$i - 1][$j - 1] + 1);
        } else {
            $dps[$i][$j] = max($dps[$i - 1][$j], $dps[$i][$j - 1]);
        }
    }
}

echo $dps[strlen($s)][strlen($t)] . PHP_EOL;
