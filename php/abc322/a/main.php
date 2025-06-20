<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $n - 2; $i++) {
    if(
        $s[$i] === 'A'
        && $s[$i + 1] === 'B'
        && $s[$i + 2] === 'C'
    ) {
        echo $i + 1 . PHP_EOL;
        exit;
    }
}
echo -1 . PHP_EOL;


//for($i = 0; $i < strlen($s) - 2; $i++) {
//    if(
//        $s[$i] === 'A'
//        && $s[$i + 1] === 'B'
//        && $s[$i + 2] === 'C'
//    ) {
//        echo $i + 1 . PHP_EOL;
//        exit;
//    }
//}
//
//echo -1 . PHP_EOL;
