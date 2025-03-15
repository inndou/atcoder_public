<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$cum_ls = [];
$cum_ls[0] = 0;
$differ_ls = [];
for($i = 1; $i <= $n; $i++) {
    $differ_ls[$as[$i - 1]] = true;
    $cum_ls[$i] = count($differ_ls);
}
$cum_rs = [];
$cum_rs[$n] = 0;
$differ_rs = [];
for($i = $n - 1; $i >= 0; $i--) {
    $differ_rs[$as[$i]] = true;
    $cum_rs[$i] = count($differ_rs);
}

$ans = 0;
for($i = 0; $i < $n; $i++) {
    $ans = max($ans, $cum_ls[$i] + $cum_rs[$i]);
}
echo $ans . PHP_EOL;