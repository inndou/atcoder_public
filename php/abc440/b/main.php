<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$ts = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

//$tmps = [];
//for($i = 0; $i < $n; $i++) {
//    $tmps[] = [$i + 1, $ts[$i]];
//}
//usort($tmps, fn($x, $y) => $x[1] <=> $y[1]);
////print_r($tmps);
//echo implode(' ', array_slice(array_column($tmps, 0), 0, 3)) . PHP_EOL;

asort($ts);
echo implode(' ', array_slice(array_map(fn($x) => $x + 1, array_keys($ts)), 0, 3)) . PHP_EOL;

//asort($ts);
//$anss = [];
//$cnt = 0;
//foreach($ts as $key => $value) {
//    $anss[] = $key + 1;
//    $cnt++;
//    if($cnt >= 3) {
//        break;
//    }
//}
//echo implode(' ', $anss) . PHP_EOL;



// TODO  配列の中に[index, value]を入れてソートが書きやすい



