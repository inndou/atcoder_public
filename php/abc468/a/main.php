<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for($i = 0; $i < $n - 2; $i++) {
    if($as[$i] < $as[$i + 1] && $as[$i+1] > $as[$i + 2]) {
        $ans++;
    }
}
echo $ans . PHP_EOL;

