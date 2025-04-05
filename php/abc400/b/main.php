<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$x = 0;
for($i = 0; $i <= $m; $i++) {
    $x += pow($n, $i);
    if($x > pow(10, 9)) {
        echo 'inf' . PHP_EOL;
        exit;
    }
}
echo $x . PHP_EOL;
