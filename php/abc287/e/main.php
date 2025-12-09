<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$trie = new Trie();
$ss = [];
for($i = 0; $i < $n; $i++) {
    [$s] = fscanf(STDIN, "%s");
    $trie->insert($s);
    $ss[] = $s;
}

for($i = 0; $i < $n; $i++) {
    $s = $ss[$i];
    $strlen_max = 0;
    for ($j = 1; $j < strlen($s) + 1; $j++) {
        $cnt = $trie->countWordsWithPrefix(substr($s, 0, $j));
        if($cnt <= 1) continue;
        $strlen_max = max($j, $strlen_max);
    }
    echo $strlen_max . PHP_EOL;
}



class Trie
{
    private array $_root = [
        'word_end_count' => 0, // 同じ$wordの場合も含む
        'word_count' => 0,
        'children' => []
    ];
    private int $_all_word_count = 0; // 同じ$wordの場合も含む


    /**
     * $wordの挿入
     * @param string $word
     * @return void
     */
    public function insert(string $word): void {
        $chars = str_split($word);
        $node =& $this->_root; // 参照渡しで$this->_rootの中身を段階的に更新
        $node['word_count']++;

        foreach ($chars as $char) {
            if (!isset($node['children'][$char])) {
                $node['children'][$char] = ['word_end_count' => 0, 'word_count' => 0, 'children' => []];
            }
            $node =& $node['children'][$char];
            $node['word_count']++;
        }
        $node['word_end_count']++;
        $this->_all_word_count++;
    }

    /**
     * $wordが存在するか
     * @param string $word
     * @return bool
     */
    public function hasWord(string $word): bool {
        $node = $this->walk($word);
        return $node !== null && $node['word_end_count'] > 0;
    }

    /**
     * $prefixを持つ$wordが存在するか
     * @param string $prefix
     * @return bool
     */
    public function hasPrefix(string $prefix): bool {
        $node = $this->walk($prefix);
        return $node !== null && $node['word_count'] > 0;
    }

    /**
     * $prefixを持つ$wordの数
     * @param string $prefix
     * @return int
     */
    public function countWordsWithPrefix(string $prefix): int {
        $node = $this->walk($prefix);
        if($node === null) {
            return 0;
        } else {
            return $node['word_count'];
        }
    }

    /**
     * $prefixをもつ$word
     * @param string $prefix
     * @param int|null $limit
     * @return array
     */
    public function selectWordsWithPrefix(string $prefix, ?int $limit = null): array {
        // TODO
    }


    /**
     * @param string $string
     * @return array|null
     */
    private function walk(string $string): ?array {
        $node = $this->_root;
        foreach (str_split($string) as $char) {
            if (isset($node['children'][$char]) === true) {
                $node = $node['children'][$char];
            } else {
                return null; // 文字列を全部持たない場合、null
            }
        }
        return $node;
    }

    /**
     * $wordの削除
     * @param string $word
     * @return void
     */
    public function delete(string $word):void {
        // TODO
    }

    /**
     * 初期化
     * @return void
     */
    public function reset(): void {
        $this->_root = ['word_end_count' => 0, 'word_count' => 0, 'children' => []];
        $this->_all_word_count = 0;
    }
}

//// TODO 文字コードの指定
//$trie = new Trie();
//
//$trie->insert('apple');
//$trie->insert('app');
//$trie->insert('application');
//$trie->insert('あか');
//$trie->insert('あか');
//
//var_dump($trie->hasWord('app')); // true
//var_dump($trie->hasPrefix('appl')); // true
//var_dump($trie->countPrefix('app')); // 3（apple, app, application）
//
////print_r($trie->selectWordsWithPrefix('app')); // ['app','apple','application']
//
//var_dump($trie->hasWord('app')); // false
//var_dump($trie->countPrefix('app')); // 2
//
////$trie->delete('app');  // 1件削除
////print_r($trie->selectWordsWithPrefix('あ')); // ['あか','あか'](同じ$wordの場合も含む)
