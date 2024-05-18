<?php




[$h] = fscanf(STDIN, "%d");

$height = 0;
for($i = 0; $i <= 100; $i++) {
	$height += pow(2, $i);
	if($h < $height) {
		echo ($i + 1) . PHP_EOL;
		exit;
	}
}