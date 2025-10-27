<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$a = 1;
for ($i = 1; $i < $n; $i++) {
    $a = $a + calcPosCnt($a);
}
echo $a . PHP_EOL;
function calc(int $i):int {
    if($i ==~ 0) return 0;
    $digits = str_split($i);
    return array_sum($digits);
}



