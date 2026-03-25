<?php

[$n] = fscanf(STDIN, "%d");
[$t] = fscanf(STDIN, "%s");
[$a] = fscanf(STDIN, "%s");
//[$n, $s] = fscanf(STDIN, "%d %d");
//$ts = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


for($i = 0; $i < $n; $i++) {
    if($t[$i] === 'o' && $a[$i] === 'o') {
        echo 'Yes' . PHP_EOL;
        exit;
    }
}

echo 'No' . PHP_EOL;
