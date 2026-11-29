import itertools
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


def main() -> None:
    n, m, k = map(int, input().split())

    edges = []
    for i in range(m):
        u, v, w = map(int, input().split())
        u -= 1; v -= 1
        edges.append((u, v, w))

    combinations = list(itertools.combinations(range(m), n - 1))
    ans = sys.maxsize
    for combination_values in combinations:
        uf = UnionFind(n)
        w_sum = 0
        is_united = True
        for i in combination_values:
            u, v, w = edges[i]
            if uf.is_united(u, v):
                is_united = False
                break
            uf.unite(u, v)
            w_sum = (w_sum + w)

        if is_united:
            ans = min(ans, w_sum % k)

    print(ans)





if __name__ == '__main__':
    main()




















