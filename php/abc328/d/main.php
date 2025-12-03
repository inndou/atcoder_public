<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ss = str_split($s);

$stacks = [];
$s_pre1 = '';
$s_pre2 = '';
$s_len = count($ss);
for($i = 0; $i < $s_len; $i++) {

    if(
        $s_pre2 == 'A'
        && $s_pre1 == 'B'
        && $ss[$i] == 'C'
    ) { // ABCにマッチ
        array_pop($stacks);
        array_pop($stacks);

        $s_pre2 = $stacks[count($stacks) - 2] ?? '';
        $s_pre1 = $stacks[count($stacks) - 1] ?? '';
    } else {
        $stacks[] = $ss[$i];

        $s_pre2 = $s_pre1;
        $s_pre1 = $ss[$i];
    }
}

echo implode('', $stacks) . PHP_EOL;












