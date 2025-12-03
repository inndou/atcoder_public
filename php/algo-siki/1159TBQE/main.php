<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $l] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));

dfsA(0, $as[0]);

function dfs($parent_pos, $parent_value)
{
    global $s_maps;

    $child_pos = $parent_pos * 2 + 1;
    checkHeap($parent_value, $child_pos);
    if(isset($s_maps[$child_pos])) {
        dfsA($child_pos, $s_maps[$child_pos]);
    }

    $child_pos = $parent_pos * 2 + 2;
    checkHeap($parent_value, $child_pos);
    if(isset($s_maps[$child_pos])) {
        dfsA($child_pos, $s_maps[$child_pos]);
    }
}

echo 'Yes' . PHP_EOL;


function checkHeap($parent_value, $child_pos) {
    global $s_maps;
    if(isset($s_maps[$child_pos])) {
        if($s_maps[$child_pos] > $parent_value) {
            echo 'No' . PHP_EOL;
            exit;
        }
    }
}



