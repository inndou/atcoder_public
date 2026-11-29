<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k, $x] = fscanf(STDIN, "%d %d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


rsort($as);
$a_sum = 0;
for($i = $n - $k; $i < $n; $i++) {
    $a = $as[$i];
    $a_sum += $a;
    if($a_sum >= $x) {
        echo $i + 1 . PHP_EOL;
        exit;
    }
}
echo -1 . PHP_EOL;


//sort($as);
//$a_fill = 0;
//$a_empty = 0;
//for($i = 0; $i < $n; $i++) {
//    $a = $as[$i];
//    $a_empty += $a;
//    if ($a_empty < $x && $i >= $k - 1) { // 足りず
//        echo -1 . PHP_EOL;
//        exit;
//    }
//    if($n - $k > $i) {
//        continue;
//    }
//    $a_fill += $a;
//    if ($a_fill >= $x) { // 超えた
//        echo $i + 1 . PHP_EOL;
//        exit;
//    }
//}


//}
//echo -1 . PHP_EOL;
//for($i = 0; $i < min($n - $k + 1, $k); $i++) {
//    if($as[$i] >= $x) {
//        echo min($n - $k + 1, $k) . PHP_EOL;
//        exit;
//    }
//}
//echo -1 . PHP_EOL;


// TODO 選んだ後に最悪の選び方をされると考える
//   5 3 102
//   1 50 51 100 100
//   サンプルでwaが頻出



