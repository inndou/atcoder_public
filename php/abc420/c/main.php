<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for($i = 0; $i < $n; $i++) {
    $ans += min($as[$i], $bs[$i]);
}

for($i = 0; $i < $q; $i++) {
    [$c, $x, $v] = fscanf(STDIN, "%s %d %d");

    $value_pre = min($as[$x - 1], $bs[$x - 1]);
    if($c === 'A') {
        $as[$x - 1] = $v;
    } else {
        $bs[$x - 1] = $v;
    }
    $value_cur = min($as[$x - 1], $bs[$x - 1]);
    $ans += $value_cur - $value_pre;
    echo $ans . PHP_EOL;
}


