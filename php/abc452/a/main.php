<?php

//[$n] = fscanf(STDIN, "%d");
[$m, $d] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if(
    ($m === 1 && $d === 7)
    || ($m === 3 && $d === 3)
    || ($m === 5 && $d === 5)
    || ($m === 7 && $d === 7)
    || ($m === 9 && $d === 9)
) {
    echo 'Yes' . PHP_EOL;
} else {
    echo 'No' . PHP_EOL;
}




