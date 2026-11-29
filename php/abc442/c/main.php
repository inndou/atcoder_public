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

//$results = factorial($n);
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
//        $numerator = $results[$rest];
//        $denominator = gmp_mul($results[$member_num], $results[$rest - $member_num]);
//        $anss[] = gmp_div($numerator, $denominator);
//        $anss[] = gmp_strval(gmp_div($rest * ($rest - 1) * ($rest - 2), factorial($member_num)));
        $anss[] = gmp_strval(gmp_div($rest * ($rest - 1) * ($rest - 2), gmp_fact($member_num)));
    }
}
echo implode(' ', $anss) . PHP_EOL;


function factorialMod(int $n, int $mod): int{
    $value = 1;
    while($n > 1){
        $value = ($value * $n) % $mod;
        $n--;
    }

    return $value;
}




