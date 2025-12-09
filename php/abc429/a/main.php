<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $n; $i++) {
    if($i >= $m) {
        echo 'Too Many Requests' . PHP_EOL;
    } else {
        echo 'OK' . PHP_EOL;
    }
}
