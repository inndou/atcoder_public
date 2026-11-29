<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$maps = [];
for($i = 0; $i < $m; $i++) {
    [$a, $b] = fscanf(STDIN, "%d %d");
    if($a < $b) {
        [$a, $b] = [$b, $a];
    }
    $maps["{$a}:{$b}"] ??= 0;
    $maps["{$a}:{$b}"]++;
}
$ans = 0;
foreach($maps as $key => $cnt) {
    if($cnt >= 2) {
        $ans++;
    }
}
echo $ans . PHP_EOL;


