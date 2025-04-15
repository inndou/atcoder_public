<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for($i = 0; $i < 1000; $i++) {
    $pin = str_pad($i, 3, '0', STR_PAD_LEFT);
    $pin_index = 0;

    if($pin == 022) {
        $hoge = '';
    }

    for($j = 0; $j < strlen($s); $j++) {
        if($s[$j] === $pin[$pin_index]) {
            $pin_index++;
        }
        if($pin_index === 3) {
            $ans++;
            break;
        }
    }
}

echo $ans . PHP_EOL;
