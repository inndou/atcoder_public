<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$free = $m - ($n - 1) * 10;
$anss = [];
search($n, $free, []);

function search($k, $l, $arrays) {
    global $n, $free, $anss;

    // 再帰完了条件
    if($l === 0 || $k === 0) {
        $anss[] =  implode(' ', $arrays);
        return;
    }

    for($i = 0; $i < $l; $i++) {
        array_push($arrays, $i + 1 + (10 * ($n - $k)) + ($free - $l));
        search($k - 1, $l - $i, $arrays);
        array_pop($arrays);
    }
}

echo count($anss) . PHP_EOL;
foreach ($anss as $ans) {
    echo $ans . PHP_EOL;
}