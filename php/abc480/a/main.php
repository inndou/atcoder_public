<?php

[$s1] = fscanf(STDIN, "%s");
[$s2] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if($s1[0] === 'A' && $s1[1] === 'D') {
    echo 'Yes' . PHP_EOL;
    exit;
}
if($s1[1] === 'A' && $s1[0] === 'D') {
    echo 'Yes' . PHP_EOL;
    exit;
}

if($s2[0] === 'A' && $s2[1] === 'D') {
    echo 'Yes' . PHP_EOL;
    exit;
}
if($s2[1] === 'A' && $s2[0] === 'D') {
    echo 'Yes' . PHP_EOL;
    exit;
}

if($s1[0] === 'A' && $s2[0] === 'D') {
    echo 'Yes' . PHP_EOL;
    exit;
}
if($s2[0] === 'A' && $s1[0] === 'D') {
    echo 'Yes' . PHP_EOL;
    exit;
}

if($s1[1] === 'A' && $s2[1] === 'D') {
    echo 'Yes' . PHP_EOL;
    exit;
}
if($s2[1] === 'A' && $s1[1] === 'D') {
    echo 'Yes' . PHP_EOL;
    exit;
}
echo 'No' . PHP_EOL;
