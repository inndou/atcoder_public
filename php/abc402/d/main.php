<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
while ($stdin = trim(fgets(STDIN))) {
	$abs[] = explode(' ', $stdin);
}

$lines = [];
// TODO どうして保存
// TODO 1に揃える

foreach ($abs as $ab_values) {
    [$a, $b] = $ab_values;
    $a_tmp = $a - 1;
    $b_tmp = $b + $a_tmp;
    $lines[$b_tmp % $n] ??= 0;
    $lines[$b_tmp % $n]++;
}

$line_cums = [];
$line_cums[0] = 0;
$i = 1;
$line_curs = [];
foreach ($lines as $line_key => $line_value) {
    $line_cums[$i] = $line_cums[$i - 1] + $line_value;
    $line_curs[$i] = $line_value;
    $i++;
}
$ans = 0;
for ($i = 2; $i < count($line_cums); $i++) {
    $ans += $line_cums[$i - 1] * ($line_cums[$i] - $line_cums[$i - 1]);
}

echo $ans . PHP_EOL;

