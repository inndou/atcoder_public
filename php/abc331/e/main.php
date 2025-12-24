<?php

//[$n] = fscanf(STDIN, "%d");
//use Ds\Set;

[$n, $m, $l] = fscanf(STDIN, "%d %d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];

arsort($as);
arsort($bs);


$cd_set = [];
for($i = 0; $i < $l; $i++) {
    [$c, $d] = fscanf(STDIN, "%d %d");
    $c--; $d--;
//    if($c > $d) {
//        [$c, $d] = [$d, $c];
//    }
    $cd_set["{$c}:{$d}"] = true;
}

$ans = PHP_INT_MIN;
foreach($as as $a_key => $a) {
    foreach ($bs as $b_key => $b) {
//        if($a_key > $b_key) {
//            [$a_key, $b_key] = [$b_key, $a_key];
//        }
        if(isset($cd_set["{$a_key}:{$b_key}"]) === true) {
            continue;
        }
        $ans = max($ans, $a + $b);
        break;
    }
}
echo $ans . PHP_EOL;























//$queue_a = new SplPriorityQueue();
//for($i = 0; $i < $n; $i++) {
//    $queue_a->insert($as[$i], $as[$i]);
//}
//$queue_b = new SplPriorityQueue();
//for($i = 0; $i < $m; $i++) {
//    $queue_b->insert($bs[$i], $bs[$i]);
//}

//arsort($as);
//arsort($bs);
//
//$cd_set = [];
//while ($stdin = trim(fgets(STDIN))) {
//	[$c, $d] = array_map('intval', explode(' ', $stdin));
//    $cd_set["{$c}:{$d}"] = true;
//}
//
//$ans = PHP_INT_MIN;
//foreach($as as $a_key => $a) {
//    $a_key++;
//    foreach($bs as $b_key => $b) {
//        $b_key++;
//
//        if(isset($cd_set["{$a_key}:{$b_key}"]) === true) {
//            continue;
//        }
//
//        $ans = max($ans, $a + $b);
//        break;
//    }
//}
//echo $ans . PHP_EOL;
//
//




// TODO 20250903 解答見
// TODO 解説 1つを固定してもう一方からペアであるのを除外 最大を求めて、もとに戻す を繰り返す
// TODO 解説 1つを固定してもう一方を並び替え、スキップしつつ最大があったら を繰り返す O(n + llogn) スキップするのは高々l回

