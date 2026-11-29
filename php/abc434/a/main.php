<?php

//[$n] = fscanf(STDIN, "%d");
[$w, $b] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$n = 0;
while($n * $b <= $w * 1000) {
    $n++;
}

echo $n . PHP_EOL;

for ($n = 0; $n < 1000000; $n++) {
    if ($w * 1000 < $n * $b) break;
}

echo $n . PHP_EOL;



