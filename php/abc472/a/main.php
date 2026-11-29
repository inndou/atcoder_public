<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < strlen($s); $i++) {
    if($s[$i] !== 'A') {
        $s[$i] = '.';
    }
}

echo $s . PHP_EOL;
