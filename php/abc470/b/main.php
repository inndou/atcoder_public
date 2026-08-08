<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$cs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$cs = explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = array_fill(0, $n, 0);
for($i = 0; $i < $n; $i++) {
    $dists[$cs[$i]] ??= 0;
    $dists[$cs[$i]]++;
}
echo $n - max($dists) . PHP_EOL;


