<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [];
for($i = 0; $i = strlen($s); $i++) {
    $dists[$s[$i]] ??= 0;
    $dists[$s[$i]] += 1;
}

if($dists['E'] > $dists['W']) {
    echo 'East' . PHP_EOL;
} else {
    echo 'West' . PHP_EOL;
}
