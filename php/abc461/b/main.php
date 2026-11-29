<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $n; $i++) {
    $a = $as[$i] - 1;
    $b = $bs[$a] - 1;
    if($b !== $i) {
        echo 'No' . PHP_EOL;
        exit;
    }
}

echo 'Yes' . PHP_EOL;


