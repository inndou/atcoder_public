<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [];
$anss = [];
for($i = 0; $i < $n; $i++) {
    $dists[$as[$i]] ??= 0;
    $dists[$as[$i]]++;
    $anss[$as[$i]] = $i;
}

asort($dists);

$dist_max = PHP_INT_MIN;
foreach($dists as $dist => $value) {
    if($value > 1) {
        break;
    }
    $dist_max = max($dist_max, $dist);
}

if($dist_max === PHP_INT_MIN ) {
    echo -1 . PHP_EOL;
    exit();
}
echo $anss[$dist_max] + 1 . PHP_EOL;
