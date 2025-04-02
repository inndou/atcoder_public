<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$cums = [];
$cums[0] = 0;
for($i = 1; $i <= $n; $i++) {
    $cums[$i] = $cums[$i - 1] + $as[$i - 1];
}

$cum_dists = [];
foreach($cums as $cum ) {
    if(isset($cum_dists[(string)$cum])) {
        $cum_dists[(string)$cum]++;
    } else {
        $cum_dists[(string)$cum] = 1;
    }
}

# ここまで1秒

$ans = 0;
foreach($cums as $cum ) {
    if(isset($cum_dists[(string)($cum + $k)])) {
        if($k == 0) {
            $ans += $cum_dists[(string)($cum + $k)] - 1;
        } else {
            $ans += $cum_dists[(string)($cum + $k)];
        }
    }
    $cum_dists[(string)$cum]--;
}
echo $ans . PHP_EOL;
