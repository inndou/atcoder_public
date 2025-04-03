<?php

[$d] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if($d == 'S') {
    echo 'N';
} else if($d == 'N') {
    echo 'S';
} else if($d == 'W') {
    echo 'E';
} else if($d == 'E') {
    echo 'W';
} else if($d == 'SW') {
    echo 'NE';
} else if($d == 'SE') {
    echo 'NW';
} else if($d == 'NW') {
    echo 'SE';
} else if($d == 'NE') {
    echo 'SW';
}
echo PHP_EOL;