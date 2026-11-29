<?php

//[$n] = fscanf(STDIN, "%d");
[$d, $f] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = $f;
while($ans < $d) {
    $ans += 7;
}

if($ans - $d === 0) {
    echo 7 . PHP_EOL;
    exit;
}
echo $ans - $d . PHP_EOL;


