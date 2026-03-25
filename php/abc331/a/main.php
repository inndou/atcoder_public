<?php

//[$n] = fscanf(STDIN, "%d");
[$M, $D] = fscanf(STDIN, "%d %d");
[$y, $m, $d] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


if($d === $D) {
    if($m === $M) {
        $y++;
        $m = 1;
        $d = 1;
    } else {
        $m++;
        $d = 1;
    }
} else {
    $d++;
}

echo "{$y} {$m} {$d}" . PHP_EOL;
