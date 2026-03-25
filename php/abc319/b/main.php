<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$divisors = [];
for($i = 1; $i <= 9; $i++) {
    if($n % $i === 0) {
        $divisors[] = $i;
    }
}

//var_dump($divisors);

for($i = 0; $i <= $n; $i++) {
    $anss = [];
    foreach ($divisors as $divisor) {
        if($i % intdiv($n, $divisor) === 0) {
            $anss[] = $divisor;
        }
    }
    if(count($anss) === 0) {
        echo '-';
        continue;
    }
    echo min($anss);
}
echo PHP_EOL;