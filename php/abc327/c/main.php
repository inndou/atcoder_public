<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$as = [];
while ($stdin = trim(fgets(STDIN))) {
	$as[] = explode(' ', $stdin);
}

for($i = 0; $i < 9; $i += 3) {
    for($j = 0; $j < 9; $j += 3) {
        $min_as = [];
        for($k = $i; $k < $i + 3; $k++) {
            for($l = $j; $l < $j + 3; $l++) {
                $min_as[] = $as[$k][$l];
            }
        }
        $min_as_uniques = array_unique($min_as);
        if(count($min_as_uniques) !== 9) {
            echo 'No' . PHP_EOL;
            exit;
        }
    }
}
for($i = 0; $i < 9; $i++) {
    $min_as = [];
    for($j = 0; $j < 9; $j++) {
        $min_as[] = $as[$i][$j];
    }
    $min_as_uniques = array_unique($min_as);
    if(count($min_as_uniques) !== 9) {
        echo 'No' . PHP_EOL;
        exit;
    }
}
for($i = 0; $i < 9; $i++) {
    $min_as = [];
    for($j = 0; $j < 9; $j++) {
        $min_as[] = $as[$j][$i];
    }
    $min_as_uniques = array_unique($min_as);
    if(count($min_as_uniques) !== 9) {
        echo 'No' . PHP_EOL;
        exit;
    }
}

echo 'Yes' . PHP_EOL;
