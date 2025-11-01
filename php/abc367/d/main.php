<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$cums = array_fill(0, $n * 2, 0);
for($i = 1; $i < $n * 2; $i++) {
    $a = $as[($i - 1) % $n];
    $cums[$i] = $cums[$i - 1] + $a;
}
//var_dump($cums);

//$dists = array_fill(0, $n, array_fill(0, $m, 0));
$dists = array_fill(0, $m, []);
//$dists = array_fill(0, $n * 2, array_fill(0, $m, 0));
for($i = 0; $i < $n * 2; $i++) {
    $cum = $cums[$i];
    $dists[$cum % $m][] = $i;
//    $dists[$i] = $dists[$i - 1]; // TODO tle
//    $dists[$i][$cum % $m]++;
}

//var_dump($dists);

$ans = 0;
for($i = 0; $i < $n; $i++) {
    $cum = $cums[$i];
    $dist_values = $dists[$cum % $m];

    $left = bisectRight($i, $dist_values);
    $right = bisectLeft($i + $n, $dist_values);

//    echo $left . ':' . $right . PHP_EOL;

    $ans += $right - $left;
}

function bisectRight(int $target, array $array): int {
    $ok = -1;
    $ng = count($array);
    while ($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if ($array[$mid] <= $target) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }
    $ok++;

    return $ok;
}

function bisectLeft(int $target, array $array): int {
    $ok = -1;
    $ng = count($array);
    while ($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if ($array[$mid] < $target) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }
    $ok++;

    return $ok;
}
echo $ans . PHP_EOL;

//for($i = 1; $i <= $n; $i++) {
////    echo $dists[$i + $n - 1][$cum % $m] - $dists[$i][$cum % $m] . PHP_EOL;
////    $ans += $dists[$i + $n - 1][$cum % $m] - $dists[$i][$cum % $m];
//    $dist1 = 0;
//    if(isset($dists[$i + $n - 1][$cum % $m]) === true) {;
//        $dist1 = $dists[$i + $n - 1][$cum % $m];
//    }
//    $dist2 = 0;
//    if(isset($dists[$i][$cum % $m]) === true) {
//        $dist2 = $dists[$i][$cum % $m];
//    }
//    $ans += $dist1 - $dist2;
//}
//
//echo $ans . PHP_EOL;


// TODO 20251031 余りの数字毎に個数を累積和した場合、tle/mleになる
//   余りの数字毎に個数を疎に累積和した場合、ok？(探索は二分探索で？)
//   $nと$mを常にごっちゃになっていたので、$modに修正($nも$round_numに修正




//$dists[0] = 0;
//for($i = 0; $i < $n; $i++) {
//	$dists[$i + 1] = $dists[$i] + $as[$i];
//}
//
//$remainders = [];
//for($i = 0; $i < $n; $i++) {
//	$remainders[$i] = $dists[$i + 1] % $m;
//}
//
//$remainder_counts = [];
//for($i = 0; $i < $n; $i++) {
//	$remainder_counts[$remainders[$i]] = $remainder_counts[$remainders[$i]] ?? 0;
//	$remainder_counts[$remainders[$i]]++;
//}
//
//// 算出
//$ans = 0;
//for($i = 0; $i < $n; $i++) {
//	$self_remainder = $remainders[$i];
//	$hoge = $m - $self_remainder;
//	$ans += $remainder_counts[$hoge] ?? 0;
//}
//
//echo $ans . PHP_EOL;
//
//
