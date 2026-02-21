import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, k, q = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    uf = UnionFind(n)
    for i in range(n - 1):
        if abs(a_s[i] - a_s[i + 1]) <= k:
            uf.unite(i, i + 1)

    for i in range(q):
        l, r = map(int, input().split())
        if uf.find(l - 1) == uf.find(r - 1):
            print('Yes')
        else:
            print('No')


class UnionFind:
    def __init__(self, n):
        self.__node_root_nodes = [-1] * n
        self.__root_node_sizes = [1] * n

    def find(self, node):
        if self.__node_root_nodes[node] == -1:
            return node

        nodes = []
        while self.__node_root_nodes[node] != -1:
            nodes.append(node)
            node = self.__node_root_nodes[node]

        for nodeTmp in nodes:
            self.__node_root_nodes[nodeTmp] = node

        return node

    def unite(self, node_x, node_y):
        root_node_x = self.find(node_x)
        root_node_y = self.find(node_y)

        if root_node_x == root_node_y:
            return False

        if self.__root_node_sizes[root_node_x] > self.__root_node_sizes[root_node_y]:
            root_node_x, root_node_y = root_node_y, root_node_x

        self.__node_root_nodes[root_node_x] = root_node_y
        self.__root_node_sizes[root_node_y] += self.__root_node_sizes[root_node_x]

        return True

    def getNodeRootNodes(self):
        return self.__node_root_nodes

    def getRootNodeSizes(self):
        return self.__root_node_sizes



if __name__ == '__main__':
    main()



