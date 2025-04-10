<?php

[$q] = fscanf(STDIN, "%d");

$heaps = [];
for ($i = 0; $i < $q; $i++) {
    [$v] = fscanf(STDIN, "%d");

//    echo $v . PHP_EOL;
//
    $heaps[] = $v;

    $child_pos = count($heaps) - 1;
    $child_value = $heaps[$child_pos];

    while ($child_pos > 0) {
        $parent_pos = intdiv($child_pos - 1, 2);
        $parent_value = $heaps[$parent_pos];

        if($child_value > $parent_value) {
            // 親子の値を入れ替えて上昇
            $heaps[$parent_pos] = $child_value;
            $heaps[$child_pos] = $parent_value;

            $child_pos = $parent_pos;
            // $child_valueは同じものが上昇していく
        } else {
            break;
        }
    }
}

echo implode(' ', $heaps) . PHP_EOL;
