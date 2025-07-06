<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];



for($i = 0; $i < $t; $i++) {
    [$n] = fscanf(STDIN, "%d");
    $as = array_map('intval', explode(' ', trim(fgets(STDIN))));

    if(abs($as[0]) === abs($as[1])) {
        $dists = [];
        for($j = 0; $j < $n; $j++) {
            if(abs($as[$j]) !== abs($as[0])) {
                echo 'No' . PHP_EOL;
                continue 2;
            }

            $dists[$as[$j]] ??= 0;
            $dists[$as[$j]]++;
        }
        if(count($dists) === 1) {
            echo 'Yes' . PHP_EOL;
            continue;
        } else if(count($dists) === 2) {
            if(
                $dists[$as[0]] === $dists[-$as[0]]
                || $dists[$as[0]] === $dists[-$as[0]] + 1
                || $dists[$as[0]] + 1 === $dists[-$as[0]]
            ) {
                echo 'Yes' . PHP_EOL;
                continue;
            } else {
                echo 'No' . PHP_EOL;
                continue;
            }
        } else {
            echo 'No' . PHP_EOL;
            continue;
        }
    }

    usort($as, function ($x, $y) {
        return abs($x) <=> abs($y);
    });
    $r_pres = null;
    $s_pre = $as[0];
    for($j = 1; $j < $n; $j++) {
        $s_cur = $as[$j];
        $r_curs = [$s_cur, $s_pre];

        if($r_pres === null) {
            $s_pre = $s_cur;
            $r_pres = $r_curs;
            continue;
        }

        if(gmp_strval(gmp_mul($r_curs[0], $r_pres[1])) == gmp_strval(gmp_mul($r_curs[1], $r_pres[0]))) { // 一致
            $s_pre = $s_cur;
            $r_pres = $r_curs;
        } else {
            echo 'No' . PHP_EOL;
            continue 2;
        }
    }

    echo 'Yes' . PHP_EOL;
}


