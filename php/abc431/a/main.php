<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $b] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if($h > $b) {
    echo $h - $b . PHP_EOL;
} else {
    echo 0 . PHP_EOL;
}


