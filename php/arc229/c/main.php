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

    $odds = new SplQueue();
    $odd_cnt = 0;
    $evens = new SplQueue();
    $even_cnt = 0;
    for($j = 0; $j < $n; $j++) {
        $a = $as[$j];
        if($a % 2 === 0) {
            $even_cnt++;
            $evens->enqueue($a);
        } else {
            $odd_cnt++;
            $odds->enqueue($a);
        }
    }

    $anss = [];
    for($j)
    if($odd_cnt > $even_cnt) {
        $anss[]
    }

}
