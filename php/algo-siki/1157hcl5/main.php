<?php

[$q] = fscanf(STDIN, "%d");
//[$n, $l] = fscanf(STDIN, "%d %d");
//$ts = array_map('intval', explode(' ', trim(fgets(STDIN))));
$root_node = new Node();
for($i = 0; $i < $q; $i++) {
    $stdin = trim(fgets(STDIN));
    [$query, $value] = explode(' ', trim($stdin));

    if($query == 0) {
        // 最初のクエリでは $root の値を設定する
        if ($i === 0) {
            $root_node->value = $value;
            continue;
        }

        // 新しいノードを作成し、二分探索木に挿入する
        $node = new Node($value);
        insert($root_node, $node);
    } else if($query == 1) {
        $is_find = search($root_node, $value);
        if($is_find === true) {
            echo 'Yes' . PHP_EOL;
        } else {
            echo 'No' . PHP_EOL;
        }
    } else {
        $is_deleted = delete($root_node, $value);
        if($is_deleted === true) {
            echo 'Completed' . PHP_EOL;
        } else {
            echo 'Error' . PHP_EOL;
        }
    }
}


function minNode($node)
{
    while ($node->left !== null) {
        $node = $node->left;
    }
    return $node;
}

// 二分探索木からキー $v のノードを削除する関数
function delete(Node $root_node, int $value)
{
    $parent_node = $root_node;

    while ($parent_node !== null) {
        if ($parent_node->value == $value) {
            break;
        } else if ($value <= $parent_node->value) {
            $child_node = $parent_node->left;
        } else {
            $child_node = $parent_node->right;
        }
        $parent_node = $child_node;
    }

    // $nodeがない場合、抜け出す
    if ($parent_node === null) {
        return false;
    }

    // $parent_node->value == $value の場合、こちらに来る

    // 左右の子
    if ($parent_node->left !== null && $parent_node->right !== null) {
        // $parent_nodeが適切な値になるまでずらす
        // 右側の最小の$node
        $next_value = minNode($parent_node->right)->value;
        delete($next_value);
        $parent_node->value = $next_value;
    } else { // 一方の子
        $parent_parent_node = $parent_node->parent;
        $child_node = null;
        // 子の決定
        if ($parent_node->left !== null) {
            $child_node = $parent_node->left;
        }
        if ($parent_node->right !== null) {
            $child_node = $parent_node->right;
        }

        // 子の親の決定
        if ($child_node !== null) {
            $child_node->parent = $parent_parent_node;
        }

        // 親の親の子の決定
        if ($parent_parent_node === null) {
            // $root_nodeの場合の特殊な処理
            $root_node = $child_node;
        } else {
            if ($parent_parent_node->left === $parent_node) {
                $parent_parent_node->left = $child_node;
            } elseif ($parent_parent_node->right === $parent_node) {
                $parent_parent_node->right = $child_node;
            }
        }

        unset($parent_node);
    }

    // 削除成功
    return true;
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

