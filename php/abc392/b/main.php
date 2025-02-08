<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$anss = [];
for($i = 1; $i <= $n; $i++) {
    if(in_array($i, $as) === false) {
        $anss[] = $i;
    }
}
echo count($anss) . PHP_EOL;
echo implode(' ', $anss) . PHP_EOL;
