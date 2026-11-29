<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$ss = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$ans = '';
for($i = 0; $i < $n; $i++) {
   $ans .= (string)judge($ss[$i]);
}
echo $ans . PHP_EOL;

function judge(string $ss): int {
    $char = $ss[0];
    if($char === 'a' || $char === 'b' || $char === 'c') {
        $c = 2;
    } else if($char === 'd' || $char === 'e' || $char === 'f') {
        $c = 3;
    } else if($char === 'g' || $char === 'h' || $char === 'i') {
        $c = 4;
    } else if($char === 'j' || $char === 'k' || $char === 'l') {
        $c = 5;
    } else if($char === 'm' || $char === 'n' || $char === 'o') {
        $c = 6;
    } else if($char === 'p' || $char === 'q' || $char === 'r' || $char === 's') {
        $c = 7;
    } else if($char === 't' || $char === 'u' || $char === 'v') {
        $c = 8;
    } else if($char === 'w' || $char === 'x' || $char === 'y' || $char === 'z') {
        $c = 9;
    }
    return $c;
}



