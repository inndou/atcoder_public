<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w, $n] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$xys = array_fill(0, $h, []);
$yxs = array_fill(0, $w, []);
for($i = 0; $i < $n; $i++) {
    [$x, $y] = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $xys[$x - 1][$y - 1] = true;
    $yxs[$y - 1][$x - 1] = true;
}

[$q] = fscanf(STDIN, "%d");
for ($i = 0; $i < $q; $i++) {
    $queries = array_map('intval', explode(' ', trim(fgets(STDIN))));

    if($queries[0] === 1){
        $x = $queries[1];
        echo count($xys[$x - 1]) . PHP_EOL;
        foreach($xys[$x - 1] as $y => $bool) {
            unset($yxs[$y][$x - 1]);
        }
        $xys[$x - 1] = [];
    } else {
        $y = $queries[1];
        echo count($yxs[$y - 1]) . PHP_EOL;
        foreach($yxs[$y - 1] as $x => $bool) {
            unset($xys[$x][$y - 1]);
        }
        $yxs[$y - 1] = [];
    }
}


// TODO 20250818 ok 考察とコーディングに若干時間かかり


//$count_xs = [];
//$count_ys = [];
//$dist_xys = [];
//$dist_yxs = [];
//for ($i = 0; $i < $n; $i++) {
//    [$x, $y] = array_map('intval', explode(' ', trim(fgets(STDIN))));
//    $count_xs[$x - 1] ??= 0;
//    $count_xs[$x - 1] += 1;
//    $count_ys[$y - 1] ??= 0;
//    $count_ys[$y - 1] += 1;
//    $dist_xys[$x - 1][$y - 1] = true;
//    $dist_yxs[$y - 1][$x - 1] = true;
//}
//[$q] = fscanf(STDIN, "%d");
//for ($i = 0; $i < $q; $i++) {
//    [$num, $target] = array_map('intval', explode(' ', trim(fgets(STDIN))));
//    $target--;
//
//    if($num === 1) {
//        if(isset($count_xs[$target]) === false || $count_xs[$target] === 0) {
//            echo 0 . PHP_EOL;
//            continue;
//        }
//        echo $count_xs[$target] . PHP_EOL;
//        $count_xs[$target] = 0;
//        foreach ($dist_xys[$target] as $y => $book) {
////            if($count_ys[$y] === 0) continue;
//            $count_ys[$y]--;
//        }
//    } else {
//        if(isset($count_ys[$target]) === false || $count_ys[$target] === 0) {
//            echo 0 . PHP_EOL;
//            continue;
//        }
//        echo $count_ys[$target] . PHP_EOL;
//        $count_ys[$target] = 0;
//        foreach ($dist_yxs[$target] as $x => $bool) {
////            if($count_xs[$x] === 0) continue;
//            $count_xs[$x]--;
//        }
//    }
//}


