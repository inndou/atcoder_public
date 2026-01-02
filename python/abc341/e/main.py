import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


class SegmentTree:
    def __init__(self, n: int):
        self.__leaf_size = 1
        while self.__leaf_size <= n:
            self.__leaf_size *= 2
        self.__trees = [0] * self.__leaf_size * 2

    def update(self, leaf_pos: int, leaf_value: int) -> None:
        child_pos = leaf_pos + self.__leaf_size
        self.__trees[child_pos] = leaf_value

        while child_pos > 1:
            parent_pos = child_pos // 2

            child_left_pos = parent_pos * 2
            child_right_pos = parent_pos * 2 + 1
            parent_value = self.__trees[child_left_pos] + self.__trees[child_right_pos]
            self.__trees[parent_pos] = parent_value

            child_pos = parent_pos

    def query(self, leaf_left_pos: int, leaf_right_pos: int, segment_root_pos: int, segment_left_pos: int,
              segment_right_pos: int) -> int:
        # 全部含む
        if leaf_left_pos <= segment_left_pos and segment_right_pos <= leaf_right_pos:
            return self.__trees[segment_root_pos]

        # 全部含まない
        if segment_right_pos <= leaf_left_pos or leaf_right_pos <= segment_left_pos:
            return 0

        segment_mid_pos = (segment_left_pos + segment_right_pos) // 2
        segment_left_value = self.query(leaf_left_pos, leaf_right_pos, segment_root_pos * 2, segment_left_pos,
                                        segment_mid_pos)
        segment_right_value = self.query(leaf_left_pos, leaf_right_pos, segment_root_pos * 2 + 1, segment_mid_pos,
                                         segment_right_pos)
        return segment_left_value + segment_right_value

    def get_leaf_size(self) -> int:
        return self.__leaf_size

    def get_trees(self) -> list[int]:
        return self.__trees

# st = SegmentTree(n)
# st.update(0, 1)
# st.update(1, 2)
# st.update(2, 3)
# st.update(3, 4)
# st.update(4, 5)
# print(st.get_trees())
# print(st.query(0, 1, 1, 0, st.get_leaf_size()))
# print(st.query(1, 3, 1, 0, st.get_leaf_size()))
# print(st.query(0, 5, 1, 0, st.get_leaf_size()))
# print(st.query(3, 5, 1, 0, st.get_leaf_size()))

def main() -> None:
    n, q = map(int, input().split())
    s = input()
    # a_s = input().split()
    # a_s = [input().split() for _ in range(n)]

    # line = ''
    st = SegmentTree(n)
    for i in range(len(s)):
        if i == 0:
            continue

        # line += str(abs(int(s[i]) - int(s[i - 1])))
        st.update(i - 1, abs(int(s[i]) - int(s[i - 1])))


    # print(st.get_trees())
    # print(line)

    for i in range(q):
        queries = list(map(int, input().split()))
        l = queries[1] - 1
        r = queries[2] - 1

        if queries[0] == 1:
            l_value = st.query(l - 1, l, 1, 0, st.get_leaf_size())
            if l_value == 0:
                st.update(l - 1, 1)
            else:
                st.update(l - 1, 0)
            r_value = st.query(r, r + 1, 1, 0, st.get_leaf_size())
            if r_value == 0:
                st.update(r, 1)
            else:
                st.update(r, 0)

        else:
            sum = st.query(l, r, 1, 0, st.get_leaf_size())
            # print(sum, r - l)
            if sum == r - l:
                print("Yes")
            else:
                print("No")



if __name__ == '__main__':
    main()




















