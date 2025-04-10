<?php

[$q] = fscanf(STDIN, "%d");

$heaps = [];
for ($i = 0; $i < $q; $i++) {
    $queries = array_map('intval', explode(' ', trim(fgets(STDIN))));


    if($queries[0] === 0) {
        push($queries[1]);
    } else {
        echo pop() . PHP_EOL;
    }
//    push($queries[0]);
}

//var_dump($heaps);

function pop() {
    global $heaps;

    // 先頭の値を掃除し、最後尾の値を先頭に移動
    $front_value = $heaps[0];
    $tail_value = array_pop($heaps);
    if(count($heaps) === 0) { // 最後の1つのときは先頭の値を掃除し、最後尾の値を先頭に移動した場合、空にならなくなるので別処理
        return $front_value;
    }
    $heaps[0] = $tail_value;

    $parent_pos = 0;
    $parent_value = $heaps[$parent_pos];

    while ($parent_pos < count($heaps)) {
        $child_left_pos = $parent_pos * 2 + 1;
        if(isset($heaps[$child_left_pos])) { // bubbleUpのときのように0に収束しないので再チェック
            $child_left_value = $heaps[$child_left_pos];
        } else {
            $child_left_value = PHP_INT_MIN;
        }
        $child_right_pos = $parent_pos * 2 + 2;
        if(isset($heaps[$child_right_pos])) { // bubbleUpのときのように0に収束しないので再チェック
            $child_right_value = $heaps[$child_right_pos];
        } else {
            $child_right_value = PHP_INT_MIN;
        }

        // TODO
        if($child_left_value === PHP_INT_MIN && $child_right_value === PHP_INT_MIN) {
            break;
        }

        $child_pos = $child_left_pos;
        $child_value = $child_left_value;
        if($child_right_value > $child_left_value) {
            $child_pos = $child_right_pos;
            $child_value = $child_right_value;
        }

        if($child_value > $parent_value) {
            // 親子の値を入れ替えて下降
            $heaps[$parent_pos] = $child_value;
            $heaps[$child_pos] = $parent_value;

            $parent_pos = $child_pos;
            // $child_valueは同じものが下降していく
        } else {
            break;
        }
    }

    return $front_value;
}



function push($value)
{
    global $heaps;
    $heaps[] = $value;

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

