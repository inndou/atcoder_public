<?php

////[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));


sort($as);

while ($stdin = trim(fgets(STDIN))) {
	[$b, $k] = explode(' ', $stdin);

    $ok = -10 ** 9;
    $ng = 10 ** 9;
    while ($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if (calcPosCnt($mid, $b) < $k) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }
    echo $ok + 1 . PHP_EOL;
}

function calcPosCnt($x, $b): int {
    global $apple_increase_rates;
    $right_target_pos = bisectRight($x + $b, $apple_increase_rates);
//    echo $right_target_pos;
    $left_target_pos = bisectLeft(-$x + $b, $apple_increase_rates);
//    echo $left_target_pos;
    return $right_target_pos - $left_target_pos;
}


function bisectRight($target, $array) {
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
    return $ok + 1;
}

function bisectLeft($target, $array) {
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
    return $ok + 1;
}






// TODO 20251028 bisectLeftとbisectRightを同じパーツにしていた。ケアレスミスをなくすように修正する。おおまかな方針は2つの二分探索でok