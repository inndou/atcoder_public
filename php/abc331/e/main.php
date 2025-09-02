<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m, $l] = fscanf(STDIN, "%d %d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];

$queue_a = new SplPriorityQueue();
for($i = 0; $i < $n; $i++) {
    $queue_a->insert($as[$i], $as[$i]);
}
$queue_b = new SplPriorityQueue();
for($i = 0; $i < $m; $i++) {
    $queue_b->insert($bs[$i], $bs[$i]);
}

$cd_set = [];
while ($stdin = trim(fgets(STDIN))) {
	[$c, $d] = array_map('intval', explode(' ', $stdin));
    $cd_set["{$c}:{$d}"] = true;
}

while(true) { // TODO 完了条件

    // TODO 貪欲に値を取る方法はある？(ある。二分探索？ 尺取り法？ - 2つの配列なし 連長圧縮？)
}







// TODO 解説 1つを固定してもう一方からペアであるのを除外 最大を求めて、もとに戻す を繰り返す
// TODO 解説 1つを固定してもう一方を並び替え、スキップしつつ最大があったら を繰り返す O(n + llogn) スキップするのは高々l回

