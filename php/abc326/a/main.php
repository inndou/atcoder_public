<?php

//[$n] = fscanf(STDIN, "%d");
[$x, $y] = fscanf(STDIN, "%d %d");
//$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}



if((0 < $x - $y && $x - $y <= 3) || (0 < $y - $x && $y - $x <= 2)) {
    echo 'Yes' . PHP_EOL;
    exit;
}
echo 'No' . PHP_EOL;





//[$x, $y] = fscanf(STDIN, "%d %d");
//
//if($x > $y && $x - $y <= 3) {
//	echo 'Yes' . PHP_EOL;
//} else if($x < $y && $y - $x <= 2) {
//	echo 'Yes' . PHP_EOL;
//} else {
//	echo 'No' . PHP_EOL;
//}


