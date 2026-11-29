<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$query_recs = [];
$mass  = str_repeat('.', $n);
for($i = 0; $i < $q; $i++) {
    $queries = explode(' ', trim(fgets(STDIN)));
    if($queries[0] === '1') {
        $x = intval($queries[1]) - 1;
        if($mass[$x] === '.') {
            $mass[$x] = '#';
        } else {
            $mass[$x] = '.';
        }
    } else {
        $c = $queries[1];
    }
    $query_recs[] = $queries;
}

//echo $mass . PHP_EOL;
$tiles = [];
$not_tiles = [];
for($i = 0; $i < $n; $i++) {
    if($mass[$i] === '#') {
        $tiles[$i] = true;
    } else {
        $not_tiles[$i] = true;
    }
}

$col = str_repeat('a', $n);
for($i = $q - 1; $i >= 0; $i--) {
    $queries = $query_recs[$i];
    if($queries[0] === '1') {
        $x = intval($queries[1]) - 1;
        if(isset($tiles[$x])) {
            unset($tiles[$x]);
            $not_tiles[$x] = true;
        } else if(isset($not_tiles[$x])) {
            unset($not_tiles[$x]);
            $tiles[$x] = true;
        }
    } else {
        $c = $queries[1];
        foreach($not_tiles as $not_tile => $_) {
            $col[$not_tile] = $c;
        }
        $not_tiles = [];
    }
}

echo $col . PHP_EOL;











