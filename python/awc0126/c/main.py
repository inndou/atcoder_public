import os
import sys
from collections import deque

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())

    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]
    graphs:list[list[int]] = [[] for i in range(n)]
    for _ in range(m):
        u, v, s = map(int, input().split())
        u -= 1
        v -= 1
        if s == 1:
            graphs[u].append(v)
            graphs[v].append(u)


    que:deque[int] = deque()
    que.append(0)
    dists = [-1] * n
    dists[0] = 0
    while len(que) > 0:
        node = que.popleft()
        dist = dists[node]

        for neighbor_node in graphs[node]:
            if dists[neighbor_node] != -1:
                continue

            dists[neighbor_node] = dist + 1
            que.append(neighbor_node)


    # print(graphs)
    # print(dists)
    print(dists[n - 1])


if __name__ == '__main__':
    main()


























