<?php

[$n, $d] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$i = $n - 1;
$count = 0;
while(true) {
    if($s[$i] === '@') {
        $s[$i] = '.';
        $count++;
    }
    $i--;

    if($count === $d) {
        break;
    }
}

echo $s . PHP_EOL;


