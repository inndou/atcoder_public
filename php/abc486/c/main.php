<?php

[$n, $k] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for($i = 0; $i < $k; $i++) {
    $is_continue = false;
    for ($j = $i; $j < $n; $j += $k) {
        if($s[$j] === 'o') {
            if($is_continue === false) {
                $ans++;
            }
            $is_continue = true;
        } else {
            $is_continue = false;
        }
    }
}

echo $ans . PHP_EOL;


