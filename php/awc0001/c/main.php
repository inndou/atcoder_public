<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
$ds = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

rsort($ds);

$sum = 0;
for($i = $k; $i < $n; $i++){
//    echo $i . PHP_EOL;
    $sum += $ds[$i];
}

echo $sum . PHP_EOL;
