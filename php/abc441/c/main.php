<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k, $x] = fscanf(STDIN, "%d %d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


sort($as);

for($i = 0; $i < min($n - $k + 1, $k); $i++) {
    if($as[$i] >= $x) {
        echo min($n - $k + 1, $k) . PHP_EOL;
        exit;
    }
}
echo -1 . PHP_EOL;

