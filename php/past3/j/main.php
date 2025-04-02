<?php

[$n, $m] = fscanf(STDIN, '%d %d');
$as = explode(' ', trim(fgets(STDIN)));

// -の最大値で埋める
$children = array_fill(0, $n, -PHP_INT_MAX);

// TODO ルーぷにいれる

// 並び替え
asort($as);

// 二分探索
$sushi = 2;
$ok = -1;
$ng = $n;
while ($ng - $ok > 0) {
	$mid = intdiv($ok + $ng, 2);
}




