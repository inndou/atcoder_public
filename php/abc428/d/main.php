<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

const _MAX = 30; // TODO

//$cums[0] = 0;
//for($i = 1; $i < _MAX; $i++) {
//    $
//}


for($i = 0; $i < $t; $i++) {
    [$c, $d] = fscanf(STDIN, "%d %d");

    $d_len = strlen($d + $c);
    $ans = 0;
    for($j = 0; $j < $d_len; $j++) {
        $min = $c . '1' . str_repeat('0', $j);
        if($j === $d_len - 1) {
            $max = $c . ($d + $c);
        } else {
            $max = $c . str_repeat('9', $j + 1);
        }

//        echo $min . PHP_EOL;
//        echo $max . PHP_EOL;
//        echo intval(gmp_sqrt($min)) . PHP_EOL;
//        echo intval(gmp_sqrt($max)) . PHP_EOL;
        $base_min = intval(gmp_sqrt($min));
        $base_max = intval(gmp_sqrt($max)) + 1;
        $ans += $base_max - $base_min - 1;
        if($base_min ** 2 ===  intval($min)) {
            $ans++;
        }
        if(($base_max - 1) ** 2 ===  intval($max)) {
            $ans--;
        }
    }
    echo $ans . PHP_EOL;
}
