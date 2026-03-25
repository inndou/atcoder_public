<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m, $p] = fscanf(STDIN, "%d %d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

sort($bs);

$b_cums = array_fill(0, $m + 1, [0, 0]);
for($i = 1; $i <= $m; $i++) {
    $b_cums[$i][0] = $b_cums[$i - 1][0] + $bs[$i - 1];
    $b_cums[$i][1] = $bs[$i - 1];
}

//var_dump($b_cums);

$ans = 0;
foreach($as as $a) {
    $ok = 0;
    $ng = count($b_cums);
    while($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if($b_cums[$mid][1] <= $p - $a) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }

    $ans += $b_cums[$ok][0] + $a * $ok;
    $ans += (count($b_cums) - $ok - 1) * $p;
}

echo $ans . PHP_EOL;
