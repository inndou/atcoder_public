import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


class UnionFind:
    __node_root_nodes: list[int]
    __root_node_sizes: list[int]

    def __init__(self, n: int) -> None:
        self.__node_root_nodes = [-1] * n
        self.__root_node_sizes = [0] * n

    def find(self, node_x: int) -> int:
        if self.__node_root_nodes[node_x] == -1:
            return node_x

        nodes = []
        node = node_x
        while self.__node_root_nodes[node] != -1:
            nodes.append(node)
            node = self.__node_root_nodes[node]

        for i in nodes:
            self.__node_root_nodes[i] = node

        return node

    def unite(self, node_x: int, node_y: int) -> bool:
        root_node_x = self.find(node_x)
        root_node_y = self.find(node_y)
        if root_node_x == root_node_y:
            return False

        if self.__root_node_sizes[root_node_x] < self.__root_node_sizes[root_node_y]:
            root_node_x, root_node_y = root_node_y, root_node_x

        self.__node_root_nodes[root_node_y] = root_node_x
        self.__root_node_sizes[root_node_x] += self.__root_node_sizes[root_node_y]
        return True

    def is_united(self, node_x: int, node_y: int) -> bool:
        root_node_x = self.find(node_x)
        root_node_y = self.find(node_y)
        if root_node_x == root_node_y:
            return True

        return False

    def get_trees(self)->list[int]:
        return self.__node_root_nodes


def main() -> None:
    # n = int(input())
    h, w = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    grids: list[str] = []
    for i in range(h):
        s = input()
        grids.append(s)

    y_s = [1, 0, -1, 0]
    x_s = [0, 1, 0, -1]
    mod = 998244353
    union_find = UnionFind(h * w)
    # 連結
    for y in range(h):
        for x in range(w):
            if grids[y][x] == '.': continue
            node = pack_node(y, x, h, w)
            for dir in range(4):
                neighbor_y = y + y_s[dir]
                neighbor_x = x + x_s[dir]

                # 範囲外
                if neighbor_y < 0 or neighbor_y >= h or neighbor_x < 0 or neighbor_x >= w: continue
                # 色
                if grids[neighbor_y][neighbor_x] == '.': continue

                neighbor_node = pack_node(neighbor_y, neighbor_x, h, w)
                union_find.unite(node, neighbor_node)
                # print(node, neighbor_node)

    # 連結数
    denominator = 0
    jointed_count = 0
    for y in range(h):
        for x in range(w):
            if grids[y][x] == '.':
                denominator += 1

            node = pack_node(y, x, h, w)
            if union_find.find(node) == node and grids[y][x] == '#':
                jointed_count += 1

    # 連結成分数(find)
    numerator = 0
    for y in range(h):
        for x in range(w):
            if grids[y][x] == '#': continue
            node = pack_node(y, x, h, w)
            joint_nodes = []
            for dir in range(4):
                neighbor_y = y + y_s[dir]
                neighbor_x = x + x_s[dir]

                # 範囲外
                if neighbor_y < 0 or neighbor_y >= h or neighbor_x < 0 or neighbor_x >= w: continue
                # 色
                if grids[neighbor_y][neighbor_x] == '.': continue

                neighbor_node = pack_node(neighbor_y, neighbor_x, h, w)
                joint_nodes.append(union_find.find(neighbor_node))

            if len(joint_nodes) == 0:
                left_node_count = jointed_count + 1
                numerator = (numerator + left_node_count) % mod
            else:
                jointing_node_count = len(set(joint_nodes)) - 1
                left_node_count = jointed_count - jointing_node_count
                numerator = (numerator + left_node_count) % mod

    print(numerator * pow(denominator, mod - 2, mod) % mod)


def pack_node(y: int, x: int, h: int, w: int) -> int:
    return y * w + x

def unpack_node(node: int, h: int, w: int) -> tuple[int, int]:
    return node // w, node % w


if __name__ == '__main__':
    main()















