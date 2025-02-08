<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$ks = [];
$as = [];
while ($stdin = trim(fgets(STDIN))) {
	$kas = explode(' ', $stdin);
    $ks[] = $kas[0];
    $dists = [];
    for($i = 1; $i < count($kas); $i++) {
        $dists[$kas[$i]] ??= 0;
        $dists[$kas[$i]]++;
    }
    $as[] = $dists;
}

$ans_max = PHP_INT_MIN;
for($i = 0; $i < $n; $i++) {
    for($j = $i; $j < $n; $j++) {
        if($i === $j) {
            continue;
        }
        $as_is = $as[$i];
        $as_js = $as[$j];

        $ans = 0;
        foreach ($as_is as $key => $value) {
            if (isset($as_js[$key])) {
                $ans += $value * $as_js[$key] / $ks[$i] / $ks[$j];
            }
        }
        $ans_max = max($ans_max, $ans);
    }
}
echo $ans_max . PHP_EOL;