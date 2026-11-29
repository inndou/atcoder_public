<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
//for ($i = 0; $i < strlen($s); $i++) {
//    if($s[$i] === 'j' || $s[$i] === 'i') {
//        $ans ++;
//    }
//}
$ans += substr_count($s, 'i');
$ans += substr_count($s, 'j');
echo $ans . PHP_EOL;

