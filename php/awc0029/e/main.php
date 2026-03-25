<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = array_fill(0, $n, array_fill(0, $n, PHP_INT_MAX));

for($i = 0; $i < $m; $i++) {
    [$u, $v, $w] = fscanf(STDIN, "%d %d %d");
    $u--; $v--;
    $dists[$u][$v] = $w;
//    $dists[$v][$u] = $w;
}
for($i = 0; $i < $n; $i++) {
    $dists[$i][$i] = 0;
}

// ワーシャルフロイド
for ($k = 0; $k < $n; $k++) {
    for($i = 0; $i < $n; $i++) {
        for ($j = 0; $j < $n; $j++) {
            $dists[$i][$j] = min($dists[$i][$j], $dists[$i][$k] + $dists[$k][$j]);
        }
    }
}


[$s, $k] = fscanf(STDIN, "%d %d");
$ts = array_map('intval', explode(' ', trim(fgets(STDIN))));
$ts = array_map(fn($x) => $x - 1, $ts);
$sts = [$s - 1, ...$ts];
$st_flippeds = array_flip($sts);
$st_len = count($sts);

$dist_squeezeds = [];
for($i = 0; $i < $n; $i++) {
    for ($j = 0; $j < $n; $j++) {
        if(
            in_array($i, $sts, true) === true
            && in_array($j, $sts, true) === true
        ) {
            $dist_squeezeds[$st_flippeds[$i]][$st_flippeds[$j]] = $dists[$i][$j];
        }
    }
}

$dps = array_fill(0, 1 << $st_len, array_fill(0, $st_len, PHP_INT_MAX));
$dps[0][0] = 0;
for($i = 0; $i < (1 << $st_len); $i++) {
    for($j = 0; $j < $st_len; $j++) {
        for($k = 0; $k < $st_len; $k++) {
            if ($j === $k) {
                continue;
            }
            if (($i & (1 << $k)) > 1) {
                continue;
            }
            if ($dps[$i][$j] === PHP_INT_MAX || $dist_squeezeds[$j][$k] === PHP_INT_MAX) {
                continue;
            }

            $dps[$i | (1 << $k)][$k]
                = min($dps[$i | (1 << $k)][$k], $dps[$i][$j] + $dist_squeezeds[$j][$k]);
        }
    }
}
if($dps[(1 << $st_len) - 1][$s - 1] === PHP_INT_MAX) {
    echo '-1' . PHP_EOL;
    exit;
}
echo ($dps[(1 << $st_len) - 1][0]) . PHP_EOL;





