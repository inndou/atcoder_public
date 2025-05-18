<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w, $n] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$count_xs = [];
$count_ys = [];
$dist_xys = [];
$dist_yxs = [];
for ($i = 0; $i < $n; $i++) {
    [$x, $y] = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $count_xs[$x - 1] ??= 0;
    $count_xs[$x - 1] += 1;
    $count_ys[$y - 1] ??= 0;
    $count_ys[$y - 1] += 1;
    $dist_xys[$x - 1][$y - 1] = true;
    $dist_yxs[$y - 1][$x - 1] = true;
}
[$q] = fscanf(STDIN, "%d");
for ($i = 0; $i < $q; $i++) {
    [$num, $target] = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $target--;

    if($num === 1) {
        if(isset($count_xs[$target]) === false || $count_xs[$target] === 0) {
            echo 0 . PHP_EOL;
            continue;
        }
        echo $count_xs[$target] . PHP_EOL;
        $count_xs[$target] = 0;
        foreach ($dist_xys[$target] as $y => $book) {
//            if($count_ys[$y] === 0) continue;
            $count_ys[$y]--;
        }
    } else {
        if(isset($count_ys[$target]) === false || $count_ys[$target] === 0) {
            echo 0 . PHP_EOL;
            continue;
        }
        echo $count_ys[$target] . PHP_EOL;
        $count_ys[$target] = 0;
        foreach ($dist_yxs[$target] as $x => $bool) {
//            if($count_xs[$x] === 0) continue;
            $count_xs[$x]--;
        }
    }
}


