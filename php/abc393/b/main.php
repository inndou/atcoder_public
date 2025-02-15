<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for($gap = 1; $gap < strlen($s); $gap++) {
    for($start = 0; $start < $gap; $start++) {
        $str = '';
        for($i = $start; $i < strlen($s); $i += $gap) {
            $str .= $s[$i];
        }
        $ans += substr_count($str, 'ABC');
    }
}
echo $ans . PHP_EOL;

