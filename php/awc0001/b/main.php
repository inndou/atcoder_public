<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $l, $r] = fscanf(STDIN, "%d %d %d");
$ps = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$max = -1;
$ans = -1;
for($i = 0; $i < $n; $i++) {
    $p = $ps[$i];
    if($p >= $l && $p <= $r) {
        if($max < $p) {
            $max = $p;
            $ans = $i + 1;
        }
        $max = max($max, $p);
    }
}
echo $ans . PHP_EOL;
