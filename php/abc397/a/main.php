<?php

[$x] = fscanf(STDIN, "%f");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if($x >= 38.0) {
    echo '1' . PHP_EOL;
} else if($x < 37.5) {
    echo '3' . PHP_EOL;
} else {
    echo '2' . PHP_EOL;
}
