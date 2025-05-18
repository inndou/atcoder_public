<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$ws = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [];
for($i = 0; $i < $n; $i++) {
    $dists[$as[$i]] ??= [];
    $dists[$as[$i]][] = $ws[$i];
}

$ans = 0;
foreach ($dists as $a => $ws) {
    sort($ws);
    for($i = 0; $i < count($ws) - 1; $i++) {
        $ans += $ws[$i];
    }
}
echo $ans . PHP_EOL;
