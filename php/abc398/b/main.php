<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [];
for($i = 0; $i < count($as); $i++) {
    $dists[$as[$i]] ??= 0;
    $dists[$as[$i]]++;
}
rsort($dists);

if(
    isset($dists[0]) && $dists[0] >= 3
    && isset($dists[1]) && $dists[1] >= 2
) {
    echo 'Yes' . PHP_EOL;
} else {
    echo 'No' . PHP_EOL;
}

