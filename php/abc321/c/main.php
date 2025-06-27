<?php

declare(strict_types=1);

[$k] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$anss = [];

dfs(9, '');
//var_dump($anss);

function dfs(int $digit, string $num) {
    global $anss, $k;

    // 再帰完了条件
    if($digit < 0) {
        if($num !== '') {
            $anss[] = $num;
        }
        return;
    }

    dfs($digit - 1, $num . $digit);
    dfs($digit - 1, $num);
}

sort($anss);
echo $anss[$k] . PHP_EOL;

