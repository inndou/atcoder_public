<?php

[$s] = fscanf(STDIN, "%s");
[$t] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$checks = [];
for($i = 1; $i < strlen($s); $i++) {
    if(ctype_upper($s[$i]) === true ) {
        $checks[] = $s[$i - 1];
    }
}

foreach($checks as $check) {
    $has = false;
    for($i = 0; $i < strlen($t); $i++) {
        if($check === $t[$i]) {
            $has = true;
        }
    }
    if($has === false) {
        echo "No" . PHP_EOL;
        exit(0);
    }
}

echo "Yes" . PHP_EOL;
