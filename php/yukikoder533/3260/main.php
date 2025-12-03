<?php

/**///[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

[$x, $y, $n] = fscanf(STDIN, "%d %d %d");

for($i = 0; $i < $n; $i++) {
    [$u, $v] = fscanf(STDIN, "%d %d");

    $is_same = false;
    if($u === 0 && $v === 0) {
        $is_same = true;
    } elseif(intdiv($v- 1, $y) === intdiv($u - 1, $y)) {
        $is_same = true;
    }
    if($is_same) {
        echo abs(hoge($v, $x, $y) - hoge($u, $x, $y)) . PHP_EOL;
    } else {
        echo abs(hoge($v, $x, $y) + hoge($u, $x, $y)) . PHP_EOL;
    }
}

function hoge($value, $x, $y){
    if($value === 0) return 0;
    if($value % $y === 0) {
        return $value % $y + $y;
    } else {
        return $value % $y;
    }
}



