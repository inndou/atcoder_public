<?php

[$x] = fscanf(STDIN, "%d");
//[$a, $b, $d] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


if($x >= 0) {
    echo intdiv($x + 9, 10) . PHP_EOL;
} else {
    echo intdiv($x, 10) . PHP_EOL;
}

echo intdiv(-55, 10) . PHP_EOL;
echo intval(-5.5) . PHP_EOL;


//if($x > 0) {
//    echo intdiv($x + 9, 10) . PHP_EOL;
//} else {
////    echo gmp_strval(gmp_div($x, 10)) . PHP_EOL;
//    echo intdiv($x, 10) . PHP_EOL;
//}







//[$x] = fscanf(STDIN, "%d");
//
//if($x >= 0) {
//    echo intdiv($x + 9, 10) . PHP_EOL;
//} else {
//    echo gmp_div($x, 10) . PHP_EOL;
//}
//
//
//if($x > 0) {
//	echo intdiv($x + 9, 10) . PHP_EOL;
//} else {
//	echo intdiv($x, 10) . PHP_EOL;
//}
//

