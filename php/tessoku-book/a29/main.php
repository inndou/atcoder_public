<?php

//[$n] = fscanf(STDIN, "%d");
[$a, $b] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$mod = 1000000007;

echo powMod($a, $b, $mod) . PHP_EOL;

function powMod(int $a, int $b, int $mod) {
    $i_max = strlen(decbin($b));
    $ans = 1;
    for($i = 0; $i < $i_max; $i++) {
        if((($b >> $i) & 1) === 1) {
            $ans = $ans * $a % $mod; ;
        }
        $a = $a * $a % $mod;
    }
    return $ans;
}

