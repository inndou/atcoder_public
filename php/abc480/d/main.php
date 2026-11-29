<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$a_cums = array_fill(0, $n + 1, 0);
$left_cums = array_fill(0, $n + 1, 0);
for($i = 1; $i < $n + 1; $i++) {
    $left_cums[$i] = $left_cums[$i - 1] + $i;
    $a_cums[$i] = $a_cums[$i - 1] + $as[$i - 1];
}

$ans = 0;
for($i = 0; $i < $q; $i++) {
    [$l, $r] = fscanf(STDIN, "%d %d");
    $l--;
    $r--;
    $l_array = bisect_right($left_cums, $l);
    $l_key = $l - $left_cums[$l_array - 1];
    $r_array = bisect_right($left_cums, $r);
    $r_key = $r + 1 - $left_cums[$r_array - 1];

    $l_sum = $a_cums[$l_array] - $a_cums[$l_key];
    $r_sum = $a_cums[$r_key];
    $middle = $a_cums[$r_array] - $a_cums[$l_array - 1];
    $ans = $l_sum + $r_sum;

    echo $l_sum + $r_sum . PHP_EOL;
}


function bisect_right(array $as, int $target):int {
    $ok = -1;
    $ng = count($as);

    while ($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if ($as[$mid] <= $target) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }

    $ok++;
    return $ok;
}


