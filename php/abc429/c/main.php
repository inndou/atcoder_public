<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$dists = [];
for($i = 0; $i < $n; $i++) {
    $a = $as[$i];
    $dists[$a] ??= 0;
    $dists[$a]++;
}
$sum = array_sum($dists);

$ans = 0;
foreach($dists as $a => $cnt) {
    $rest = ($sum - $cnt);
    $ans += $rest * ($cnt - 1) * $cnt;
}

echo intdiv($ans, 2) . PHP_EOL;


