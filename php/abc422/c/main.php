<?php

[$t] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


for($i = 0; $i < $t; $i++) {
    [$na, $nb, $nc] = array_map('intval', explode(" ", trim(fgets(STDIN))));
//    echo $na + $nb + $nc . PHP_EOL;

//    $min_a_c = min($na, $nc);
//    $othor = ($na - $min_a_c) + ($nc - $min_a_c) + $nb; // TODO これがあまり聞いていない
//    echo min($min_a_c, $othor). PHP_EOL;
    $ok = -1;
    $ng = min($na, $nc) + 1;
    while ($ng - $ok > 2) {
        $mid1 = $ok + intdiv($ng - $ok, 3);
        $mid2 = $ng - intdiv($ng - $ok, 3);
        if (calcPosCnt($mid1, $na, $nb, $nc) < calcPosCnt($mid2, $na, $nb, $nc)) {
            $ok = $mid1; // 求める値は$ng側
        } else {
            $ng = $mid2; // 求める値は$ok側
        }
    }

    echo $ok + 1 . PHP_EOL;



//    for($j = 0; $j < min($na, $nc); $j++) {
//        echo calc($j, $na, $nb, $nc) . PHP_EOL;
//    }
//    echo PHP_EOL;
}

function calc(int $a_c_cnt, int $na, int $nb, int $nc) {
    $othor = ($na - $a_c_cnt) + ($nc - $a_c_cnt) + $nb;
    return min($a_c_cnt, $othor);
}


