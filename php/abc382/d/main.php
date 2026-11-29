<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$anss = [];
for($i = 1; $i < 11; $i++) {
    dfs(0, [$i]);
}
echo count($anss) . PHP_EOL;
foreach ($anss as $ans) {
    echo $ans . PHP_EOL;
}

function dfs(int $depth, array $routes) {
    global $n, $m, $ans_set;
    // 再帰完了条件
    if($depth === $n - 1) {
        $ans_set[] = implode(" ", $routes);
    }

    $route_pre = $routes[$depth];

    for($dist = 0; $dist < 10; $dist++) {
        $route_cur = $route_pre + $dist + 10;

        // 枝切り TODO もっとできる
        if($route_cur > $m || $route_cur > ($depth + 2) * 10) {
            continue;
        }

        $routes[] = $route_cur;
        dfs($depth + 1, $routes);
        array_pop($routes);
    }

}


















// TODO 20250802 時間がかかている








$free = $m - ($n - 1) * 10;
$anss = [];
search($n, $free, []);

function search($k, $l, $arrays) {
    global $n, $free, $ans_set;

    // 再帰完了条件
    if($l === 0 || $k === 0) {
        $ans_set[] =  implode(' ', $arrays);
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