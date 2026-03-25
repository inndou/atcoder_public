<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$joice_set = [];
for ($i = 0; $i < $n; $i++) {
    [$l] = fscanf(STDIN, "%d");
    $xs = array_map('intval', explode(' ', trim(fgets(STDIN))));

    for($j = 0; $j < $l; $j++) {
        $x = $xs[$j];
        if(isset($joice_set[$x]) === false) {
            echo $x . PHP_EOL;
            $joice_set[$x] = true;
            continue 2;
        }
    }
    echo 0 . PHP_EOL;
}

