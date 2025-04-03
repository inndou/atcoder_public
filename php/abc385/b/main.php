<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w, $x, $y] = fscanf(STDIN, "%d %d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$maps = [];
for($i = 0; $i < $h; $i++) {
    $stdin = trim(fgets(STDIN));
    $maps[$i] = str_split($stdin);
}
[$t] = fscanf(STDIN, "%s");


$j = $x - 1; // 縦
$k = $y - 1; // 横

$ans = 0;
$visited = array_fill(0, $h, array_fill(0, $w, false));
for($i = 0; $i < strlen($t); $i++) {
    $char = $t[$i];
    if($char === 'U') {
        if(isset($maps[$j - 1][$k]) && $maps[$j - 1][$k] !== '#') {
            $j--;
        }
    } else if($char === 'D') {
        if(isset($maps[$j + 1][$k]) && $maps[$j + 1][$k] !== '#') {
            $j++;
        }
    } else if($char === 'L') {
        if(isset($maps[$j][$k - 1]) && $maps[$j][$k - 1] !== '#') {
            $k--;
        }
    } else if($char === 'R') {
        if(isset($maps[$j][$k - 1]) && $maps[$j][$k + 1] !== '#') {
            $k++;
        }
    }

    if($visited[$j][$k] === false && $maps[$j][$k] === '@') {
        $ans++;
        $visited[$j][$k] = true;
    }
}

$j++;
$k++;
echo "{$j} {$k} {$ans}" . PHP_EOL;
