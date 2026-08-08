import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m, k = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    uvcs: list[tuple[int, int, int]] = []
    for i in range(m):
        u, v, c = map(int, input().split())
        uvcs.append((u, v, c))

    uvcs.sort(key=lambda x: x[2])

    uf = UnionFind(n)
    ans = 0
    c_max = -sys.maxsize
    for i in range(m):
        u, v, c = uvcs[i]
        u -= 1
        v -= 1
        if uf.is_united(u, v) == False:
            uf.unite(u, v)
            ans += c
            c_max = max(c_max, c)

    # print(ans, c_max)
    print(ans + c_max * k)






class UnionFind:
    def __init__(self, n: int):
        self.__root_node_sizes = [1] * n
        self.__node_root_nodes = [-1] * n


    def find(self, node: int) -> int:
        if self.__node_root_nodes[node] == -1:
            return node

        nodes = []
        while self.__node_root_nodes[node] != -1:
            nodes.append(node)
            node = self.__node_root_nodes[node]

        for node_value in nodes:
            self.__node_root_nodes[node_value] = node

        return node

    def unite(self, node_x: int, node_y: int) -> bool:

        root_x = self.find(node_x)
        root_y = self.find(node_y)
        if root_x == root_y:
            return True

        # xが常に大
        if root_x < root_y:
            root_x, root_y = root_y, root_x

        self.__node_root_nodes[root_y] = root_x
        self.__root_node_sizes[root_x] += self.__root_node_sizes[root_y]

        return False

    def is_united(self, node_x: int, node_y: int) -> bool:
        if self.find(node_x) == self.find(node_y):
            return True

        return False

    def get_root_nodes(self) -> list[int]:
        root_nodes: list[int] = []
        for node, root_node in enumerate(self.__node_root_nodes):
            if root_node == -1:
                root_nodes.append(node)

        return root_nodes

if __name__ == '__main__':
    main()







