<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$xys = [];
while ($stdin = trim(fgets(STDIN))) {
	$xys[] = array_map('intval', explode(' ', $stdin));
}


$anss = [];
for($i = 0; $i < $n; $i++) {
    [$x_from, $y_from] = $xys[$i];
    for($j = 0; $j < $n; $j++) {
        if($i === $j) continue;
        [$x_to, $y_to] = $xys[$j];
        $x_dist = $x_to - $x_from;
        $y_dist = $y_to - $y_from;

        $gcd = gmp_intval(gmp_gcd($y_dist, $y_dist));
        $x_dist = intdiv($x_dist, $gcd);
        $y_dist = intdiv($y_dist, $gcd);
        $anss["{$x_dist}:{$y_dist}"] = true;
    }
}

echo count($anss) . PHP_EOL;