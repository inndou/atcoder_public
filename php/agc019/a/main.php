<?php

[$q, $h, $s, $d] = fscanf(STDIN, "%d %d %d %d");
[$n] = fscanf(STDIN, "%d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$q_cos = $q;
$h_cos = min($q * 2, $h);
$s_cos = min($h_cos * 2, $s);
$d_cos = min($s_cos * 2, $d);

$d_num = intdiv($n, 2);
$n_rest = $n % 2;

$s_num = 0;
if($n_rest != 0) {
	$s_num = intdiv($n_rest, 1);
	$n_rest = $n_rest % 1;
}

$h_num = 0;
if($n_rest != 0) {
	$h_num = floor($n_rest / 0.5);
	$n_rest = $n_rest % 0.5;
}

$q_num = 0;
if($n_rest != 0) {
	$q_num = floor($n_rest / 0.25);
	$n_rest = $n_rest % 0.25;
}

echo $d_num * $d_cos
	+ $s_num * $s_cos
	+ $h_num * $h_cos
	+ $q_num * $q_cos . PHP_EOL;
