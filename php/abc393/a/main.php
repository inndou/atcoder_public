<?php

//[$n] = fscanf(STDIN, "%d");
[$s1, $s2] = fscanf(STDIN, "%s %s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if($s1 === 'sick' && $s2 === 'sick') {
    echo '1';
} else if($s1 === 'sick' && $s2 === 'fine') {
    echo '2';
} else if ($s1 === 'fine' && $s2 === 'sick') {
    echo '3';
} else {
    echo '4';
}
echo PHP_EOL;
