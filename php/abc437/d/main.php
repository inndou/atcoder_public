<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$mod = 998244353;

$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));

rsort($as);
sort($bs);
$b_cums = array_fill(0, $m + 1, 0);

$b_sum = array_sum($bs);
for($i = 1; $i <= $m; $i++){
    $b_cums[$i] = $b_cums[$i - 1] + $bs[$i - 1];
}


$ans = 0;
for($i = 0; $i < $n; $i++){
    $a = $as[$i];
    $b_index = bisect_left($bs, $a);
    $a_total = $a * $b_index - $a * (count($bs) - $b_index);
    $b_total = $b_sum - $b_cums[$b_index] * 2;
    $ans = ($ans + abs($a_total + $b_total) % $mod) % $mod;
}
echo $ans . PHP_EOL;



function bisect_left(array $as, int $target) {
    $ok = -1;
    $ng = count($as);

    while ($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if ($as[$mid] < $target) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }

    $ok++;
    return $ok;
}