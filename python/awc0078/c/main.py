import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    bit = BinaryIndexedTree(n + 1)
    anss = []
    for i in range(n):
        a = a_s[i]
        sum = bit.query(a)
        ans = i - sum
        anss.append([ans + 1, a])
        bit.update(a, 1)

    anss.sort(key=lambda x: x[1])
    print(*list(map(lambda x: x[0], anss)), sep="\n")
    # print(anss)




class BinaryIndexedTree:
    def __init__(self, n: int) -> None:
        self.__tree_size = 1
        while self.__tree_size < n:
            self.__tree_size *= 2

        self.__trees = [0] * (self.__tree_size + 1)

    def update(self, leaf_pos: int, leaf_value: int) -> None:
        index = leaf_pos + 1
        while index <= self.__tree_size:
            self.__trees[index] += leaf_value
            index += index & -index

    def query(self, leaf_pos: int) -> int:
        result = 0
        index = leaf_pos + 1
        while index > 0:
            result += self.__trees[index]
            index -= index & -index

        return result

    def lower_bound_prefix_sum(self, leaf_value: int) -> int:
        index_pre = 0
        step = self.__tree_size
        while step > 0:
            index_cur = index_pre + step
            if index_cur <= self.__tree_size and self.__trees[index_cur] < leaf_value:
                leaf_value -= self.__trees[index_cur]
                index_pre = index_cur

            step //= 2

        return index_pre

    def get_trees(self):
        return self.__trees

    def get_tree_size(self):
        return self.__tree_size

def get_index_next(bit: BinaryIndexedTree, index: int, exist_number) -> int:
    sum = bit.query(index) # より大きい場合
    # sum = bit.query(index - 1) # 以上の場合
    if sum > exist_number:
        return -1

    return bit.lower_bound_prefix_sum(sum + 1)

def get_index_pre(bit: BinaryIndexedTree, index: int) -> int:
    sum = bit.query(index - 1) # 未満の場合
    # sum = bit.query(index) # 以下の場合
    if sum == 0:
        return -1

    return bit.lower_bound_prefix_sum(sum)
if __name__ == '__main__':
    main()





