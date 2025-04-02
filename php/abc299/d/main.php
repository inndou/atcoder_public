<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$question = 1;
$response_pre = null;
while (true) {

	echo "? $question" . PHP_EOL;
	[$response] = fscanf(STDIN, "%d");

	if($response !== $response_pre && $response_pre !== null) {
		echo '! ' . ($question - 1) . PHP_EOL;
	}

	$question++;
	$response_pre = $response;
}
