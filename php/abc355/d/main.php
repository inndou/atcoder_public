<?php

[$n] = fscanf(STDIN, "%d");
$lrs = [];
$ls = [];
$rs = [];
while ([$l, $r] = fscanf(STDIN, "%d %d")) {
    $lrs[] = [$l, $r];
    $ls[] = $l;
    $rs[] = $r;
}
rsort($ls);
sort($rs);


$l_cums[PHP_INT_MIN] = 0;
$l_cum = 0;
for($i = 0; $i < $n; $i++) {
    $l_cum++;
    $l_cums[$ls[$i]] = $l_cum;
}

sort($ls);
$combination_max = intval($n * ($n - 1) / 2);
$rest = 0;
for($i = 0; $i < $n; $i++){
    $r = $rs[$i];

    $l_pos = bisec_left($ls, $r);
    if(isset($ls[$l_pos])) {
        $l = $ls[$l_pos];
        $hoge = $l_cums[$l];
        $rest += $hoge;
    }
}

echo $rest . PHP_EOL;

function bisec_left(array $array, int $x): int {
    $ok = -1;
    $ng = count($array);
    while ($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if($array[$mid] < $x) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }
    return ++$ok;
}


function bisec_right(array $array, int $x): int {
    $ok = -1;
    $ng = count($array);
    while ($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if($array[$mid] <= $x) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }
    return ++$ok;
}


//[$n] = fscanf(STDIN, "%d");
//$l_r_sorts = [];
//while ([$l, $r] = fscanf(STDIN, "%d %d")) {
//    $l_r_sorts[] = [$l, $r];
//}

//[$n] = fscanf(STDIN, "%d");
//$l_r_sorts = [];
//while ([$l, $r] = fscanf(STDIN, "%d %d")) {
//    $l_r_sorts[] = [$l, $r];
//}
//
//usort($l_r_sorts, function($x, $y) {
//    return $x[1] - $y[1];
//});
//
//// 累積和
//$r_dists[0] = 0;
//$count = 1;
//for($i = 0; $i < $n; $i++) {
//    $r_dists[$l_r_sorts[$i][1]] = $count;
//    $count++;
//}
//
//$r_dist_keys = array_keys($r_dists);
//$r_dist_keys[count($r_dist_keys)] = $r_dist_keys[count($r_dist_keys) - 1];
//$ans = 0;
//foreach ($l_r_sorts as $lrs) {
//    [$l, $r] = $lrs;
//
//    // $r_dist_keysから$l
//    $ok = 0;
//    $ng = count($r_dist_keys) - 1;
//    while ($ng - $ok > 1 ) {
//        $mid = intdiv($ok + $ng, 2);
//        if($r_dist_keys[$mid] < $l) {
//            $ok = $mid;
//        } else {
//            $ng = $mid;
//        }
//    }
//    $ans += $r_dists[$r_dist_keys[$ok]];
//}
//
//echo (intdiv($n * ($n - 1), 2) - $ans) . PHP_EOL;


