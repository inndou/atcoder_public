<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; 3 ** $i  <= $n; $i++) {
    if($n % (3 ** $i) !== 0) {
        continue;
    }

    $cundidate = intdiv($n, 3 ** $i);
    for($j = 0; 2 ** $j <= $cundidate; $j++) {
        if((2 ** $j) === $cundidate) {
            echo 'Yes' . PHP_EOL;
            exit;
        }
    }
}

echo 'No' . PHP_EOL;
