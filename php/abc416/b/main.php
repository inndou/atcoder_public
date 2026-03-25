<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $l, $r] = fscanf(STDIN, "%d %d %d");
[$s] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < strlen($s); $i++) {
    if($s[$i] === '.') {
        $s[$i] = 'o';
        break;
    }
    if($s[$i] === '#') {
        break;
    }
}

$has_sharp = false;
for($i = 0; $i < strlen($s); $i++) {
    if($s[$i] === '#') {
        $has_sharp = true;
    } else if($s[$i] === '.' && $has_sharp === true) {
        $s[$i] = 'o';
        $has_sharp = false;
    }
}

echo $s . PHP_EOL;
