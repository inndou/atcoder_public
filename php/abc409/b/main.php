<?php

[$n, $l] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$ans = PHP_INT_MIN;
for($i = 0; $i < $n; $i++) {
    $cnt = 0;
    foreach ($as as $a) {
        if($a >= $as[$i]) {
            $cnt++;
        }
    }
    if($cnt >= $as[$i]) {
        $ans = max($ans, $as[$i]);
    }
}

if($ans === PHP_INT_MIN) {
    echo 0 . PHP_EOL;
    exit;
}
echo $ans . PHP_EOL;
