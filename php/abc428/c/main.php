<?php

[$q] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}




$stacks = [];
for($i = 0; $i < $q; $i++) {
    $queries = explode(' ', trim(fgets(STDIN)));

    if($queries[0] === '1') {
        $char = $queries[1];
        if(count($stacks) === 0) {
            $stacks[] = $char;
        } else {
            $last_char = $stacks[count($stacks) - 1];
            if ($char === ')' && $last_char === '(') {
                array_pop($stacks);
            } else {
                $stacks[] = $char;
            }
        }
    } else {
        array_pop($stacks);
    }

    echo implode(' ', $stacks) . PHP_EOL;
    if(count($stacks) === 0) {
        echo 'Yes' . PHP_EOL;
    } else {
        echo 'No' . PHP_EOL;
    }
}
