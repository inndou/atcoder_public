<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = PHP_INT_MIN;
for($start = 0; $start < strlen($s); $start++) {
    if($s[$start] !== 't') {
        continue;
    }
    $x = 1;
    for($end = $start + 1; $end < strlen($s); $end++) {
        $t = $end - $start + 1;
        if($s[$end] === 't') {
            $x++;
            if($x < 3) {
                continue;
            }
            $ans = max($ans, ($x - 2) / ($t - 2));
        }
    }
}

if($ans === PHP_INT_MIN) {
    $ans = 0;
}
echo $ans . PHP_EOL;



