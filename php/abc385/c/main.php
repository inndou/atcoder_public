<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$hs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if($n === 1) {
    echo 1 . PHP_EOL;
    exit;
}

$ans_max = PHP_INT_MIN;
for($start = 0; $start < $n; $start++) {
    for($gap = 1; $gap < $n; $gap++) {
        $ans = 1;
        $h_pre = -1;
        for($counter = $start; $counter < $n; $counter += $gap ) {
            if($hs[$counter] == $h_pre) {
                $ans++;
            } else {
                $ans_max = max($ans_max, $ans);
                $ans = 1;
            }
            $h_pre = $hs[$counter];
        }

        $ans_max = max($ans_max, $ans);
    }
}
echo $ans_max . PHP_EOL;







//$bills = [];
//for($i = 0; $i < $n; $i++) {
//    $h = $hs[$i];
//    $bills[$h][] = $i;
//}
//
//
//foreach ($bills as $height => $dists) {
//    for($i = 0; $i < $n; $i++) {
//        foreach($dists as $dist) {
//            $diff = abs($dist - $i);
//            if($diff % 2 === 0) {
//                $ans++;
//            }
//        }
//
//    }
//
//
//}