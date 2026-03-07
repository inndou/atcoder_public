<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$cs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for($i = 0; $i < $n; $i++) {
    [$a, $b] = fscanf(STDIN, "%d %d");
    $a--;
    if($cs[$a] - $b > 0) {
        $cs[$a] -= $b;
        $ans += $b;
    } else {
        $ans += $cs[$a];
        $cs[$a] = 0;
    }
}
echo $ans . PHP_EOL;

