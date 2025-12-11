<?php

[$n] = fscanf(STDIN, "%d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$index_max = 0;
for($i = 0; $i < $n; $i++) {
    if($index_max < $i) {
        echo $index_max + 1 . PHP_EOL;
        return;
    }
    $a = $i + $as[$i] - 1;
    $index_max = max($index_max, $a);
}
echo $n . PHP_EOL;




