<?php

[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
[$s] = fscanf(STDIN, "%s");
[$t] = fscanf(STDIN, "%s");
[$q] = fscanf(STDIN, "%d");
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$s_set = [];
for($i =0; $i < $n; $i++) {
    $s_set[$s[$i]] = true;
}
$t_set = [];
for($i =0; $i < $m; $i++) {
    $t_set[$t[$i]] = true;
}


for($i = 0; $i < $q; $i++) {
    [$w] = fscanf(STDIN, "%s");
    $is_s = true;
    for($j = 0; $j < strlen($w); $j++) {
        $char = $w[$j];
        if (isset($s_set[$char]) === false) {
            $is_s = false;
            break;
        }
    }
    $is_t = true;
    for($j = 0; $j < strlen($w); $j++) {
        $char = $w[$j];
        if (isset($t_set[$char]) === false) {
            $is_t = false;
            break;
        }
    }

    if($is_s && $is_t === false) {
        echo 'Takahashi' . PHP_EOL;
    } else if($is_s === false && $is_t) {
        echo 'Aoki' . PHP_EOL;
    } else {
        echo 'Unknown' . PHP_EOL;
    }
}
