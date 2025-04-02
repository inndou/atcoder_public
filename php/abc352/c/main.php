<?php



[$n] = fscanf(STDIN, "%d");
$as = [];
$bs = [];
for($i = 0; $i < $n; $i++) {
	[$a, $b] = fscanf(STDIN, "%d %d");
	$as[] = $a;
	$bs[] = $b;
}

$head_max = 0;
$top = -1;
$body_sum = 0;
for($i = 0; $i < $n; $i++) {
	$head = $bs[$i] - $as[$i];
	if($head > $head_max) {
		$top = $i;
		$head_max = $head;
	}
	$body_sum += $as[$i];
}
echo $body_sum + $head_max . PHP_EOL;





