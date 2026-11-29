<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$j = 1;
$ans = 0;
for($i = 0; $i < $n; $i++) {
    if($j === $i) {
        $j++;
    }
    $i_plus = $i + 1;
    $j_plus = $j + 1;
    if($j >= $n) {
        break;
    }
    echo '? ' . $i_plus . ' ' . $j_plus . PHP_EOL;
    [$s] = fscanf(STDIN, "%s");
    while($j < $n && $s === 'Yes') {
        $j++;
        $j_plus = $j + 1;
        if($j < $n) {
            echo '? ' . $i_plus . ' ' . $j_plus . PHP_EOL;
            [$s] = fscanf(STDIN, "%s");
        }
    }
    if($j <= $i) {
        $j++;
    } else {
        $ans += gmp_fact($j - $i - 1);

    }
}

echo '! ' . $ans . PHP_EOL;
