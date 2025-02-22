<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$stack = [];
for($i = 0; $i < strlen($s); $i++) {
    if(count($stack) > 0) {
        $char_before = $stack[count($stack) - 1];
    } else {
        $char_before = '';
    }
    $char_after = $s[$i];
    if(
        $char_before . $char_after === '()'
        || $char_before . $char_after === '[]'
        || $char_before . $char_after === '<>'
    ) {
        array_pop($stack);
    } else {
        array_push($stack, $s[$i]);
    }
}

if(count($stack) === 0) {
    echo 'Yes' . PHP_EOL;
} else {
    echo 'No' . PHP_EOL;
}

