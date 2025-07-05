<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];


for($i = 0; $i < $t; $i++) {
    [$n] = fscanf(STDIN, "%d");
    $as = array_map('intval', explode(' ', trim(fgets(STDIN))));

    usort($as, function ($x, $y) {
        return abs($x) <=> abs($y);
    });
    $r_pres = null;
    $s_pre = $as[0];
    for($j = 1; $j < $n; $j++) {
        $s_cur = $as[$j];
        $r_curs = [$s_cur, $s_pre]; // FIXME;

        if($r_pres === null) {
            $s_pre = $s_cur;
            $r_pres = $r_curs;
            continue;
        }

        if($r_curs[0] * $r_pres[1] == $r_curs[1] * $r_pres[0]) { // 一致
            $s_pre = $s_cur;
            $r_pres = $r_curs;
        } else {
            echo 'No' . PHP_EOL;
            continue 2;
        }
    }

    echo 'Yes' . PHP_EOL;
}


