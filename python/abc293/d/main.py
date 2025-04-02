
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
        if self.__node_root_nodes[node_x] == self.__node_root_nodes[node_y]:
            return True

        return False

    def get_root_nodes(self) -> list[int]:
        root_nodes: list[int] = []
        for node, root_node in enumerate(self.__node_root_nodes):
            if root_node == -1:
                root_nodes.append(node)

        return root_nodes


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = []

    union_find = UnionFind(n)
    graphs = [[] for _ in range(n)]
    for i in range(m):
        a_str, b, c_str, d = input().split()
        a = int(a_str)
        c = int(c_str)
        a -= 1
        c -= 1
        union_find.unite(a, c)
        if b == 'R':
            graphs[a].append(c)
        else:
            graphs[c].append(a)


    root_nodes = union_find.get_root_nodes()
    loop_nodes = []
    import pydevd_pycharm
    pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

    for root_node in root_nodes:
        node = root_node
        is_first_loop = True
        while True:
            # 完了条件
            if len(graphs[node]) != 1:
                break

            if (not is_first_loop) and node == root_node:
                loop_nodes.append(node)
                break

            is_first_loop = False
            node = graphs[node][0]


    print(len(loop_nodes), end=' ')
    print(len(union_find.get_root_nodes()) - len(loop_nodes))





if __name__ == '__main__':
    main()
