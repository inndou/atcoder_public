<?php

//[$n] = fscanf(STDIN, "%d");
[$a, $b, $c, $d] = fscanf(STDIN, "%d %d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


if($c >= $a) {
    if($d >= $b) {
        echo 'No' . PHP_EOL;
    } else {
        echo 'Yes' . PHP_EOL;
    }
} else {
    echo 'No' . PHP_EOL;
}


