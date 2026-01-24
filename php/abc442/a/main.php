<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for ($i = 0; $i < strlen($s); $i++) {
    if($s[$i] === 'j' || $s[$i] === 'i') {
        $ans ++;
    }
}
//$ans += substr_count('j', $s);
//$ans += substr_count('i', $s);
echo $ans . PHP_EOL;

