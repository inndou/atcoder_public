<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");

$anss = [];
for($i = 0; $i < $n; $i++) {
    $kas = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $k = $kas[0];
    $as = array_slice($kas, 1);
    foreach ($as as $a) {
        $anss[$a - 1][] = $i + 1;
    }
}

for($i = 0; $i < $n; $i++) {
    if(isset($anss[$i]) === false) {
        echo 0 . PHP_EOL;
        continue;
    }
    echo count($anss[$i]) . ' ';
    sort($anss[$i]);
    echo implode(' ', $anss[$i]) . PHP_EOL;
}



