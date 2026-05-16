<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$prevs = array_fill(0, $n, -1);
$nexts = array_fill(0, $n, -1);

for($i = 0; $i < $q; $i++) {
    [$c, $p] = fscanf(STDIN, "%d %d");
    $c--; $p--;
    $p_pre = $prevs[$c];
    $prevs[$c] = $p;
    $nexts[$p] = $c;
    $nexts[$p_pre] = -1;
}

$anss = [];
for($i = 0; $i < $n; $i++) {
    $j = $i;
    if($prevs[$i] === -1) {
        $ans = 1;
        while($nexts[$j] !== -1) {
            $ans++;
            $j = $nexts[$j];
        }
    } else {
        $ans = 0;
    }

    $anss[] = $ans;
}
echo implode(' ', $anss) . PHP_EOL;
