<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

// 多くの本数交わっているものからの貪欲
// TODO 消したものをどう管理する？
// TODO 十中八九グラフ問題
// TODO bitからの

$as = [];
$bs = [];
$abs = [];
for($i = 0; $i < $n; $i++) {
    [$a, $b] = fscanf(STDIN, "%d %d");
    $a--; $b--;
    $as[] = $a;
    $bs[] = $b;
    $abs[] = [$a, $b];
}

for($i = 0; $i < $n; $i++) {

}