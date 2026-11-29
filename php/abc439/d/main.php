<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

// TODO 同時でわれる(考えなくてok?)
$dists = [];
for($i = 0; $i < $n; $i++) {
    $a = $as[$i];
    if($a % 3 === 0) {
        $dists[intdiv($a, 3)][3][] = $i;
    }
    if($a % 5 === 0) {
        $dists[intdiv($a, 5)][5][] = $i;
    }
    if($a % 7 === 0) {
        $dists[intdiv($a, 7)][7][] = $i;
    }
}

//print_r($dists);
$ans = 0;
foreach ($dists as $key => $dist_values) {
    // すべての比なし
    if(
        isset($dist_values[3]) === false
        || isset($dist_values[5]) === false
        || isset($dist_values[7]) === false
    ) {
        continue;
    }

    $threes = $dist_values[3];
    $fives = $dist_values[5];
    $sevens = $dist_values[7];

    foreach($fives as $five) {
        $three_len = bisect_left($threes, $five);
        $seven_len = bisect_left($sevens, $five);
        $ans += $three_len * $seven_len;

//        $three_len = bisect_right($threes, $five);
//        $seven_len = bisect_right($sevens, $five);
        $ans += (count($threes) - $three_len) * (count($sevens) - $seven_len);
    }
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


//function bisect_right(array $as, int $target) {
//    $ok = -1;
//    $ng = count($as);
//
//    while ($ng - $ok > 1) {
//        $mid = intdiv($ok + $ng, 2);
//        if ($as[$mid] > $target) {
//            $ng = $mid;
//        } else {
//            $ok = $mid;
//        }
//    }
//
//    $ok++;
//    return $ok;
//}























