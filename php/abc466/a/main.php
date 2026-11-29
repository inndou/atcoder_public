<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$xs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for ($i = 0; $i < $n; $i++) {
    if($xs[$i] >= 0) {
        echo 'No' . PHP_EOL;
        exit;
    }
}

echo 'Yes' . PHP_EOL;
