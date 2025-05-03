<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $l] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));

dfs(0, $as[0]);

function dfs($parent_pos, $parent_value)
{
    global $ss;

    $child_pos = $parent_pos * 2 + 1;
    checkHeap($parent_value, $child_pos);
    if(isset($ss[$child_pos])) {
        dfs($child_pos, $ss[$child_pos]);
    }

    $child_pos = $parent_pos * 2 + 2;
    checkHeap($parent_value, $child_pos);
    if(isset($ss[$child_pos])) {
        dfs($child_pos, $ss[$child_pos]);
    }
}

echo 'Yes' . PHP_EOL;


function checkHeap($parent_value, $child_pos) {
    global $ss;
    if(isset($ss[$child_pos])) {
        if($ss[$child_pos] > $parent_value) {
            echo 'No' . PHP_EOL;
            exit;
        }
    }
}



