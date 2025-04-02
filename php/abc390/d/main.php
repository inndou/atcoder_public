<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$n_bit = 1 << $n;
$dists = [];
// 個数を無視
for($i = 0; $i < 10; $i++) { // TODO 仮
    for($from = 0; $from < $n; $from++) {
        for($to = 0; $to < $n; $to++) {

        }
    }
}
