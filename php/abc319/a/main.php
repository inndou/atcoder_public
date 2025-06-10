<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$maps = [
    'tourist' => '3858',
    'ksun48' => '3679',
    'Benq' => '3658',
    'Um_nik' => '3648',
    'apiad' => '3638',
    'Stonefeang' => '3630',
    'ecnerwala' => '3613',
    'mnbvmar' => '3555',
    'newbiedmy' => '3516',
    'semiexp' => '3481',
];

echo $maps[$s]  . PHP_EOL;
