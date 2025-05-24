<?php

// MEMO 二分探索では解いたことあり


[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$a_origins = $as;
asort($as);

$keys = array_keys($as);
$values = array_values($as);

$cums = array_fill(0, $n + 1, 0);
$value_subs = array_fill(0, $n + 1, 0);
$value_pre = -1;
for($i = $n - 1; $i >= 0; $i--) {
    if($values[$i] === $value_pre) {
        $value_subs[$i] += $value_subs[$i + 1] + $values[$i];
        $cums[$i] += $cums[$i + 1];
    } else {
        $value_subs[$i] = $values[$i];
        $cums[$i] += $cums[$i + 1] + $value_subs[$i + 1];
    }

    $value_pre = $values[$i];
}

$key_flips = array_flip($keys);
ksort($key_flips);
$anss = [];
for($i = 0; $i < $n; $i++) {
    $anss[] = $cums[$key_flips[$i]];
}
echo implode(' ', $anss) . PHP_EOL;


//foreach ($a_origins as $a) {
//    $ok = -1;
//    $ng = $n;
//    while ($ng - $ok > 1) {
//        $mid = intdiv($ng + $ok, 2);
//        if ($values[$mid] <= $a) {
//            $ok = $mid;
//        } else {
//            $ng = $mid;
//        }
//    }
//
//    $ok++;
//
//    $anss[] = $cums[$ok];
//}
// echo implode(' ', $anss) . PHP_EOL;


