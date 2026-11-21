<?php

//[$n] = fscanf(STDIN, "%d");
[$a, $b] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if($a < 0 && $b < 0) {
    echo 'Yes' . PHP_EOL;
} else if($a > 0 && $b > 0) {
    echo 'Yes' . PHP_EOL;
} else {
    echo 'No' . PHP_EOL;
}

