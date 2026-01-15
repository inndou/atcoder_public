import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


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



def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    x_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    x_s = [0, *x_s]


    x_uniques = list({*x_s})
    x_uniques.sort(key=lambda x: int(x))
    x_unique_ranks = {value: key for key, value in enumerate(x_uniques)}

    dists = [sys.maxsize] * (n + 1)
    bit = BinaryIndexedTree(n + 1)
    tree_size = bit.get_tree_size()
    bit.update(0, 1)

    exist_count = 1
    sum = 0
    for x in x_s:
        if x == 0:
            continue

        # x_unique_rank = x_unique_ranks[x]
        index = x_unique_ranks[x]
        # x_unique_rank = x_unique_ranks[x]

        # pre
        index_pre = get_index_pre(bit, index)
        sum_pre_before = dists[index_pre] if dists[index_pre] != sys.maxsize else 0
        dists[index_pre] = min(dists[index_pre], x_uniques[index] - x_uniques[index_pre])
        sum_pre_after = dists[index_pre]

        # next
        index_next = get_index_next(bit, index, exist_count)
        sum_next_before = 0
        sum_next_after = sum_next_before
        if index_next != tree_size:
            sum_next_before = dists[index_next] if dists[index_next] != sys.maxsize else 0
            dists[index_next] = min(dists[index_next], x_uniques[index_next] - x_uniques[index])
            sum_next_after = dists[index_next] if dists[index_next] != sys.maxsize else 0

        # center
        sum_center_before = dists[index] if dists[index] != sys.maxsize else 0
        dists[index] = min(dists[index], x_uniques[index] - x_uniques[index_pre])
        sum_center_after = dists[index]
        if index_next != tree_size:
            dists[index] = min(dists[index], x_uniques[index_next] - x_uniques[index])
            sum_center_after = dists[index] if dists[index] != sys.maxsize else 0

        sum += (sum_pre_after + sum_next_after + sum_center_after) - (sum_pre_before + sum_next_before + sum_center_before)

        print(sum)

        # print(index_pre, index, index_next)

        bit.update(index, 1)
        exist_count += 1

if __name__ == '__main__':
    main()
