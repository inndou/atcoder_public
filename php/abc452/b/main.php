<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $h; $i ++) {
    for($j = 0; $j < $w; $j ++) {
        if($i === 0 || $i === $h - 1 || $j === 0 || $j === $w - 1) {
            echo '#';
        } else {
            echo '.';
        }
    }
    echo PHP_EOL;
}

