<?php

[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
$bs = explode(' ', trim(fgets(STDIN)));

$maps = [];
foreach ($as as $a) {
	$maps[$a] = 'a';
}

foreach ($bs as $b) {
	$maps[$b] = 'b';
}

ksort($maps);

$char = '';
$char_pref = 'tmp';
foreach($maps as $char) {
	if($char === $char_pref && $char === 'a'){
		echo 'Yes' . PHP_EOL;
		exit;
	}
	$char_pref = $char;
}

echo 'No' . PHP_EOL;

