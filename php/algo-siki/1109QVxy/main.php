<?php

[$q] = fscanf(STDIN, "%d");
//[$n, $l] = fscanf(STDIN, "%d %d");
//$ts = array_map('intval', explode(' ', trim(fgets(STDIN))));
$root = new Node();
for($i = 0; $i < $q; $i++) {
    $stdin = trim(fgets(STDIN));
    [$query, $value] = explode(' ', trim($stdin));

    if($query == 0) {
        // 最初のクエリでは $root の値を設定する
        if ($i === 0) {
            $root->value = $value;
            continue;
        }

        // 新しいノードを作成し、二分探索木に挿入する
        $node = new Node($value);
        insert($root, $node);
    } else {
        $is_find = search($root, $value);
        if($is_find === true) {
            echo 'Yes' . PHP_EOL;
        } else {
            echo 'No' . PHP_EOL;
        }
    }
}

function search(Node $root_node, int $value) {
    $parent_node = $root_node;

    while ($parent_node !== null) {
        if($parent_node->value === $value) {
            return true;
        } else if($parent_node->value > $value) {
            $child_node = $parent_node->left;
        } else {
            $child_node = $parent_node->right;
        }
        $parent_node = $child_node;
    }

    return false;
}


class Node{
    public ?Node $parent = null;
    public ?Node $left = null;
    public ?Node $right = null;
    public int $value;

    public function __construct(int $value = 0) {
        $this->value = $value; // ノードに付随している値
    }
}

function insert(Node $root_node, Node $node): void {
    // 最初はroot_nodeをチェック
    $parent_node = null;
    $child_node = $root_node;
    $value = $node->value;

    // $child_nodeがnullの場合、その位置に挿入する
    while ($child_node !== null) {
        $parent_node = $child_node;

        if ($value <= $parent_node->value) {
            $child_node = $parent_node->left;
        } else {
            $child_node = $parent_node->right;
        }
    }

    $node->parent = $parent_node;
    // 挿入
    if ($value <= $parent_node->value) {
        $parent_node->left = $node;
    } else {
        $parent_node->right = $node;
    }
}

