<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$pairs = [];
for($i = 0; $i < $m; $i++) {
    [$a, $b] = fscanf(STDIN, "%d %d");
    $a--; $b--;
    $pairs[$a][] = $b;
    $pairs[$b][] = $a;
}

ksort($pairs);
$member_num = 3;
$anss = [];

$results = factorial($n);
//print_r($results);

for($key = 0; $key < $n; $key++) {
    if(isset($pairs[$key]) === true) {
        $values = $pairs[$key];
    } else {
        $values = [];
    }
    $pair_num = count($values);
    $rest = $n - $pair_num - 1;
    if($rest <= 2) {
        $anss[] = 0;
    } else {
        $numerator = $results[$rest];
        $denominator = gmp_mul($results[$member_num], $results[$rest - $member_num]);
        $anss[] = gmp_div($numerator, $denominator);
    }

}
echo implode(' ', $anss) . PHP_EOL;


function factorial($n){
    $results = array_fill(0, $n + 1, 1);
    $result = 1;
    $count = 1;
    while($count <= $n) {
        $result = gmp_mul($result, $count);
        $results[$count] = $result;
        $count++;
    }
    return $results;
}




