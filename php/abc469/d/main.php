<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}
$dists = array_fill(0, $n, true);
$candidate_bases = [];
$has_additional_candidate = false;
$candidate_singles = [];
$has_single_a_candidate = false;
$has_single_b_candidate = false;
$abs = [];
$has_all_a = true;
$has_all_b = true;
for($i = 0; $i < $m; $i++) {
    [$a, $b] = fscanf(STDIN, "%d %d");
    if($i === 0) {
        $candidate_bases = [$a, $b];
    } else {
        if($candidate_bases[0] !== $a && $candidate_bases[0] !== $b) {
            $has_all_a = false;
        }
        if($candidate_bases[1] !== $a && $candidate_bases[1] !== $b) {
            $has_all_b = false;
        }
    }
    if(
        in_array($a, $candidate_bases, true) === false
        && in_array($b, $candidate_bases, true) === false
        && $has_additional_candidate === false
    ) {
        $candidates = $candidate_bases;
        $candidates[] = $a;
        $candidates[] = $b;
        $has_additional_candidate = true;
    }

    if(
        in_array($a, $candidate_bases, true) === false
        && $has_single_a_candidate === false
        && $has_additional_candidate === false
    ) {
        if(count($candidate_singles) === 0) {
            $candidates = $candidate_bases;
        } else {
            $candidates = $candidate_singles;
        }
        $candidates[] = $a;
        $has_single_a_candidate = true;
    }
    if(
        in_array($b, $candidate_bases, true) === false
        && $has_single_b_candidate === false
        && $has_additional_candidate === false
    ) {
        if(count($candidate_singles) === 0) {
            $candidates = $candidate_bases;
        } else {
            $candidates = $candidate_singles;
        }
        $candidates[] = $b;
        $has_single_b_candidate = true;
    }
    $abs[] = [$a, $b];
}

if($has_all_a === true || $has_all_b === true) {
    $anss = [];
    foreach ($abs as [$a, $b]) {
        $anss[] = $a;
        $anss[] = $b;
    }
    echo count(array_values(array_unique($anss))) - 1 . PHP_EOL;
    exit;
}

if(isset($candidates) === false) {
    $candidates = $candidate_bases;
}

sort($candidates);
$candidates = array_values(array_unique($candidates));

$combinations = [];
generateAllCombinations($combinations, $candidates, 2);
//var_dump($candidates);
//var_dump($combinations);

$ans = 0;
foreach ($combinations as [$x, $y]) {
    foreach ($abs as $ab_values) {
        if (
            in_array($x, $ab_values, true) === false
            && in_array($y, $ab_values, true) === false
        ) {
            continue 2;
        }
    }
    $ans++;
}
echo $ans . PHP_EOL;


function generateAllCombinations(array &$combinations, $array, int $k, int $start = 0, array $prefix_values = [], $depth = 0) {
    $array_length = count($array);
    // 再帰完了条件
    if ($k === 0) {
        /*
         * 高速化のために
         * $combinations[] = $prefix_values
         * ではなくarray_sliceの使用
         */
        $combinations[] = array_slice($prefix_values, 0, $depth);
        return;
    }

    for ($i = $start; $i < $array_length - ($k - 1); $i++) { // $kが増えるごとループ長さは増えている
        $value = $array[$i]; // 1値選択
        $prefix_values[] = $value; // 接頭値
        generateAllCombinations($combinations, $array, $k - 1, $i + 1, $prefix_values, $depth + 1);
        array_pop($prefix_values);
    }
    /*
     * 高速化のために
     * $combinations = array_merge($combinations, $all_combinations);
     * や
     * foreach ($all_combinations as $combination) {
     *     $combinations[] = $combination;
     * }
     * ではなく外部から渡した$combinationsで一元化
     */
}

