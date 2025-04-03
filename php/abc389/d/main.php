<?php

[$r] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if($r === 1) {
    echo 1 . PHP_EOL;
    exit;
}

$ans = 0;
for($i = 0; $i < $r; $i++) {
    $x = $i + 0.5;
    $y_max = sqrt($r * $r - $x * $x) - 0.5;
    $y_count = intdiv($y_max, 1);

    if($i === 0) { // 最初の行
        if($y_max >= 0.5) {
            $ans += 0.25;
        }
        $ans += $y_count * 0.5;
    } else {
        if($y_max >= 0.5) {
            $ans += 0.5;
        }
        $ans += $y_count;
    }
}

echo intval($ans * 4) . PHP_EOL;
