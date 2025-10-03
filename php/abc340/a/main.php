<?php

//[$n] = fscanf(STDIN, "%d");
[$a, $b, $d] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

//echo $a + $d($b - $a) . PHP_EOL;

$anss = [];
for($i = $a; $i <= $b; $i += $d){
    $anss[] = $i;
}

echo implode(' ', $anss) . PHP_EOL;
