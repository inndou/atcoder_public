<?php

[$s] = fscanf(STDIN, "%s");
[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$lrs = [];
while ($stdin = trim(fgets(STDIN))) {
	$lrs[] = array_map('intval', explode(' ', $stdin));
}



foreach ($lrs as $lr) {
	[$l, $r] = $lr;
	$sub_pre = substr($s, 0, $l - 1);
	$sub_s = substr($s, $l - 1, $r - $l + 1);
	$sub_post = substr($s, $r);

	$s = $sub_pre . strrev($sub_s) . $sub_post;
}

echo $s . PHP_EOL;

$a ??= 1;



