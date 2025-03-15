<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


for($y = 1; $y ** 3 <= 10 ** 18; $y++) {
    $rest = gmp_add($n, gmp_pow($y,  3));

    $ok = -1;
    $ng = gmp_add($rest, 1);
    while(gmp_cmp(gmp_sub($ng, $ok), 1) > 0) {
        $mid = gmp_div_q($ok + $ng, 2);
        if(gmp_cmp(gmp_pow($mid, 3), $rest) <= 0) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }

    if(gmp_cmp(gmp_add($n, gmp_pow($y, 3)), gmp_pow($ok,3)) == 0) {
        echo "{$ok} {$y}\n";
        exit;
    }
}

echo '-1' . PHP_EOL;