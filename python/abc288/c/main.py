import queue

n, m = map(int, input().split())






# TODO Unionfindの__node_root_nodesの場合、ルートノードは-1となる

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

        # root_node_xのサイズが必ず小さくなる
        if self.__root_node_sizes[root_node_x] > self.__root_node_sizes[root_node_y]:
            root_node_x, root_node_y = root_node_y, root_node_x

        self.__node_root_nodes[root_node_x] = root_node_y
        self.__root_node_sizes[root_node_y] += self.__root_node_sizes[root_node_x]

        return True

    def getNodeRootNodes(self):
        return self.__node_root_nodes

    def getRootNodeSizes(self):
        return self.__root_node_sizes





# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)




union_find = UnionFind(n)

for i in range(m):
    a, b = map(int, input().split())
    union_find.unite(a - 1, b - 1)

root_node_sizes = union_find.getRootNodeSizes()
print(root_node_sizes)
sum = 0
for i in root_node_sizes:
    sum += i - 1

print(sum)
print(m - sum)























