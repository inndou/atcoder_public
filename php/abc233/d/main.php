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
    if(isset($cum_dists['a' . $cum])) {
        $cum_dists['a' . $cum]++;
    } else {
        $cum_dists['a' . $cum] = 1;
    }
}

# ここまで1秒

$ans = 0;
foreach($cums as $cum ) {
    if(isset($cum_dists['a' . ($cum + $k)])) {
        if($k == 0) {
            $ans += $cum_dists['a' . ($cum + $k)] - 1;
        } else {
            $ans += $cum_dists['a' . ($cum + $k)];
        }
    }
    $cum_dists['a' . $cum]--;
}
echo $ans . PHP_EOL;
