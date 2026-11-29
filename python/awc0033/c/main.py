import os
import queue
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m, k, t = map(int, input().split())
    c_s = map(int, input().split())
    #a_s = [input().split() for _ in range(n)]

    graphs: list[list[int]] = [[] for _ in range(n)]
    for i in range(m):
        u, v = map(int, input().split())
        u -= 1; v -= 1
        graphs[u].append(v)
        graphs[v].append(u)

    que: queue.Queue[int] = queue.Queue()
    knowns = [0] * n
    for c in c_s:
        que.put(c - 1)
        knowns[c - 1] = t

    while que.empty() == False:
        node = que.get()
        known = knowns[node]

        for neighbor_node in graphs[node]:
            # 知っている
            if knowns[neighbor_node] >= t:
                continue

            knowns[neighbor_node] += 1
            if knowns[neighbor_node] == t:
                que.put(neighbor_node)

    # print(knowns)
    print(len(list(filter(lambda x: x >= t, knowns))))
















if __name__ == '__main__':
    main()
