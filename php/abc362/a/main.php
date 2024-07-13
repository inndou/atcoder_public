<?php

[$r, $g, $b] = fscanf(STDIN, "%d %d %d");
[$c] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if($c === 'Red'){
	echo min($g, $b) . PHP_EOL;
}elseif($c === 'Green'){
	echo min($r, $b) . PHP_EOL;
}else{
	echo min($r, $g) . PHP_EOL;
}


