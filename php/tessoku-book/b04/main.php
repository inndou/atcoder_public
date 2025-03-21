<?php
//TODO bash

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

//echo bindec($n) . PHP_EOL;

$num = 0;
$length = strlen($s);
for($i = 0; $i < $length; $i++) {
    $num = $num * 2 + intval($s[$i]);
//    if($s[$i] === '1') {
//        $num += pow(2, $length - $i - 1);
//    }
//    よりも効率的
}
echo $num . PHP_EOL;
