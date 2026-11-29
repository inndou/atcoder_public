<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $x] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$anss = [];
for($i = 0; $i < $n; $i++) {
    if($as[$i] < $x) {
        $x = $as[$i];
        $anss[$i] = 1;
    } else {
        $anss[$i] = 0;
    }
}

echo implode(' ', $anss) . PHP_EOL;
