import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")

class WeightedUnionFind:
    def __init__(self, n):
        self.__node_root_nodes = [-1] * n
        self.__root_node_sizes = [1] * n
        self.__node_weight_diffs = [[0, 0] for _ in range(n)]

    def find(self, node):
        if self.__node_root_nodes[node] == -1:
            return node

        nodes = []
        while self.__node_root_nodes[node] != -1:
            nodes.append(node)
            node = self.__node_root_nodes[node]

        cums = [0, 0]
        for nodeTmp in nodes:
            self.__node_root_nodes[nodeTmp] = node
            cums[0] += self.__node_weight_diffs[nodeTmp][0]
            cums[1] += self.__node_weight_diffs[nodeTmp][1]
            self.__node_weight_diffs[nodeTmp] = cums

        return node

    def unite(self, node_x, node_y, weight):
        root_node_x = self.find(node_x)
        root_node_y = self.find(node_y)

        if root_node_x == root_node_y:
            return False


        node_x_weight_diff = self.__node_weight_diffs[node_x]
        node_y_weight_diff = self.__node_weight_diffs[node_y]
        if self.__root_node_sizes[root_node_x] > self.__root_node_sizes[root_node_y]:
            self.__node_weight_diffs[root_node_x][0] = (node_y_weight_diff[0] - node_x_weight_diff[0]) - weight[0]
            self.__node_weight_diffs[root_node_x][1] = (node_y_weight_diff[1] - node_x_weight_diff[1]) - weight[1]
            root_node_x, root_node_y = root_node_y, root_node_x
        else:
            self.__node_weight_diffs[root_node_y][0] = (node_x_weight_diff[0] + weight[0]) - node_y_weight_diff[0]
            self.__node_weight_diffs[root_node_y][1] = (node_x_weight_diff[1] + weight[1]) - node_y_weight_diff[1]

        self.__node_root_nodes[root_node_x] = root_node_y
        self.__root_node_sizes[root_node_y] += self.__root_node_sizes[root_node_x]

        return True

    def get_node_root_nodes(self):
        return self.__node_root_nodes

    def get_root_node_sizes(self):
        return self.__root_node_sizes

    def get_weight(self, node_x):
        self.find(node_x)
        return self.__node_weight_diffs[node_x]

    def get_weight_diff(self, node_x, node_y):
        root_x = self.find(node_x)
        root_y = self.find(node_y)
        if root_x != root_y:
            return None
        else:
            weight_diff_x = self.__node_weight_diffs[node_x]
            weight_diff_y = self.__node_weight_diffs[node_y]
            return [weight_diff_x[0] + weight_diff_y[0], weight_diff_x[1] + weight_diff_y[1]]



def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    wuf = WeightedUnionFind(n)
    for i in range(m):
        a, b, x, y = map(int, input().split())
        a = a - 1; b = b - 1
        wuf.unite(a, b, [x, y])

    for i in range(n):
        weight_diff = wuf.get_weight_diff(0, i)
        if weight_diff == None:
            print("undecidable")
        else:
            print(weight_diff[0], weight_diff[1])


if __name__ == '__main__':
    main()
