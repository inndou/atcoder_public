<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $s] = fscanf(STDIN, "%d %d");
//$ts = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


for($i = 0; $i < $t; $i++) {
    [$n] = fscanf(STDIN, "%d");
    [$s] = fscanf(STDIN, "%s");

    if($n === 1) {
        echo $s . PHP_EOL;
        continue;
    }

    $start = -1;
    $is_started = false;
    $has_end = false;
    $ans = '';
    for($j = 0; $j < strlen($s) - 1; $j++) {
        if($is_started === false) {
            if ($s[$j] < $s[$j + 1]) {
                $ans .= $s[$j];
            } else {
                $start = $j;
                $is_started = true;
            }
        }

        if($is_started === true && $j !== $start) {
            $base_char = $s[$start];
            if($s[$j] > $base_char) {
                $has_end = true;
                break;
            } else {
                $ans .= $s[$j];
            }
        }
    }

    if($has_end === true) {
        $ans .= $s[$start] . substr($s, $j) ;
    } else {
        if($is_started === true) {
            if($s[$j] < $s[$start]) {
                $ans .= $s[$j] . $s[$start];
            } else {
                $ans .= $s[$start] . $s[$j];
            }
        } else {
            $ans = $s;
        }
    }

    echo $ans . PHP_EOL;
}


















