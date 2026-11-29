<?php

//[$n] = fscanf(STDIN, "%d");
[$x, $y, $z] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i <= 1000; $i++) {
    if(($x + $i) === ($y + $i) * $z) {
        echo 'Yes' . PHP_EOL;
        exit;
    }
}

echo 'No' . PHP_EOL;
