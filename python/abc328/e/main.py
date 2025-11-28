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

        self.__node_root_nodes[node_y] = root_node_x
        self.__root_node_sizes[root_node_x] += self.__root_node_sizes[root_node_y]
        print(self.__node_root_nodes)
        return True

    def is_united(self, node_x: int, node_y: int) -> bool:
        root_node_x = self.find(node_x)
        root_node_y = self.find(node_y)
        if root_node_x == root_node_y:
            return True

        return False


def main() -> None:
    # n = int(input())
    n, m, k = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    graphs = [[] for _ in range(n)]
    for _ in range(m):
        u, v, w = map(int, input().split())
        u -= 1; v -= 1
        graphs[u].append((v, w))
        graphs[v].append((u, w))

    uf = UnionFind(n)
    uf.unite(0, 1)
    uf.unite(2, 3)
    uf.unite(2, 4)
    print(uf.is_united(0, 1))
    print(uf.is_united(2, 3))
    print(uf.is_united(2, 4))
    print(uf.is_united(1, 2))

    # visiteds = set()
    # visiteds.add(0)
    # dfs(graphs, 0, 0, visiteds, n, k)


def dfs(graphs: list[list[tuple[int, int]]], node, weight, visiteds: set, n: int, k: int) -> None:
    # 再帰完了条件
    if len(visiteds) == n:
        print(visiteds)
        # TODO
        pass

    for neighbor_node, neighbor_weight in graphs[node]: # TODO 子のループを絞り込まない場合でok?
        neighbor_weight = weight + neighbor_weight

        if neighbor_node in visiteds:
            continue
        visiteds.add(neighbor_node)

        dfs(graphs, neighbor_node, neighbor_weight, visiteds, n, k)
        visiteds.remove(neighbor_node)

if __name__ == '__main__':
    main()




















