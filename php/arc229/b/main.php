<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


for($i = 0; $i < $t; $i++) {
    [$n] = fscanf(STDIN, "%d");
    $as = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $a_len = count($as);

    $a_pre = intdiv(PHP_INT_MAX, 2);
    $minuses = [];
    while(true) {
        for ($j = $a_len - 1; $j >= 0; $j--) {
            $a = $as[$j];
            if ($a_pre === 0) { // 0 * 2
                $a_pre = min(1, $a);
            } else {
                $a_pre = min($a_pre * 2, $a);
            }
            $minuses[$j - $a_len + 2] = $a_pre;
            echo $a_pre . PHP_EOL;
        }

        for ($j = 0; $j < $a_len; $j++) {
            $as[$j] -= $minuses[$j];
            $as[$j] = max($as[$j], 0);
        }
    }

    echo PHP_EOL;
}
