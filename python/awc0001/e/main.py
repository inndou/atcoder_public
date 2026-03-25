import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, k = map(int, input().split())
    a_s: list[int] = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]
    st_max = SegmentTreeMax(n)
    st_min = SegmentTreeMin(n)
    for i in range(n):
        a = a_s[i]
        st_max.update(i, a)
        st_min.update(i, a)

    ans = 0
    for i in range(0, n - k + 1):
        a_max = st_max.query(i, i + k, 1, 0, st_max.get_leaf_size())
        a_min = st_min.query(i, i + k, 1, 0, st_min.get_leaf_size())
        ans = max(ans, a_max - a_min)

    print(ans)
    # print(a_s)

class SegmentTreeMax:
    def __init__(self, n: int):
        self.__leaf_size = 1
        while self.__leaf_size < n:
            self.__leaf_size *= 2

        self.__trees = [0] * (self.__leaf_size * 2)

    def update(self, leaf_pos: int, leaf_value: int)-> None:
        child_pos = leaf_pos + self.__leaf_size
        self.__trees[child_pos] = leaf_value

        while child_pos > 1:
            parent_pos = child_pos // 2

            child_left_pos = parent_pos * 2
            child_right_pos = parent_pos * 2 + 1
            parent_value = max(self.__trees[child_left_pos], self.__trees[child_right_pos])
            self.__trees[parent_pos] = parent_value

            child_pos = parent_pos

    def query(self, leaf_left_pos: int, leaf_right_pos: int, segment_root_pos: int, segment_left_pos: int, segment_right_pos: int)-> int:
        # 範囲外
        if leaf_left_pos >= leaf_right_pos:
            return -sys.maxsize

        # pythonの場合、再帰を深くないためにループで処理
        tree_left_pos = leaf_left_pos + self.__leaf_size
        tree_right_pos = leaf_right_pos + self.__leaf_size

        value = -sys.maxsize
        while tree_left_pos < tree_right_pos:
            if tree_left_pos & 1:
                value = max(value, self.__trees[tree_left_pos])
                tree_left_pos += 1
            if tree_right_pos & 1:
                tree_right_pos -= 1
                value = max(value, self.__trees[tree_right_pos])
            tree_left_pos >>= 1
            tree_right_pos >>= 1

        return value

    def get_leaf_size(self):
        return self.__leaf_size

    def get_trees(self):
        return self.__trees

class SegmentTreeMin:
    def __init__(self, n: int):
        self.__leaf_size = 1
        while self.__leaf_size < n:
            self.__leaf_size *= 2

        self.__trees = [0] * (self.__leaf_size * 2)

    def update(self, leaf_pos: int, leaf_value: int)-> None:
        child_pos = leaf_pos + self.__leaf_size
        self.__trees[child_pos] = leaf_value

        while child_pos > 1:
            parent_pos = child_pos // 2

            child_left_pos = parent_pos * 2
            child_right_pos = parent_pos * 2 + 1
            parent_value = min(self.__trees[child_left_pos], self.__trees[child_right_pos])
            self.__trees[parent_pos] = parent_value

            child_pos = parent_pos

    def query(self, leaf_left_pos: int, leaf_right_pos: int, segment_root_pos: int, segment_left_pos: int, segment_right_pos: int)-> int:
        # 範囲外
        if leaf_left_pos >= leaf_right_pos:
            return sys.maxsize

        # pythonの場合、再帰を深くないためにループで処理
        tree_left_pos = leaf_left_pos + self.__leaf_size
        tree_right_pos = leaf_right_pos + self.__leaf_size

        value = sys.maxsize
        while tree_left_pos < tree_right_pos:
            if tree_left_pos & 1:
                value = min(value, self.__trees[tree_left_pos])
                tree_left_pos += 1
            if tree_right_pos & 1:
                tree_right_pos -= 1
                value = min(value, self.__trees[tree_right_pos])
            tree_left_pos >>= 1
            tree_right_pos >>= 1

        return value

    def get_leaf_size(self):
        return self.__leaf_size

    def get_trees(self):
        return self.__trees

if __name__ == '__main__':
    main()
