<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ss = [];
for($i = 0; $i < $n; $i++) {
    [$s] = fscanf(STDIN, "%s");
    $ss[] = $s;
}

for($i = 0; $i < $n; $i++) {
    $is_filled = false;
    for($j = 0; $j < $m; $j++) {
        if($ss[$i][$j] === 'o') {
            $is_filled = true;
        }
    }
    if($is_filled === false) {
        echo 'Faucet' . ' ' . ($i + 1) . PHP_EOL;
    }
}

for($i = 0; $i < $m; $i++) {
    $is_filled = false;
    for($j = 0; $j < $n; $j++) {
        if($ss[$j][$i] === 'o') {
            $is_filled = true;
        }
    }
    if($is_filled === false) {
        echo 'Drain' . ' ' . ($i + 1) . PHP_EOL;
    }
}



