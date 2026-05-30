import os
import sys
from collections import deque

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m, s = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    graphs: list[list[int]] = [[] for _ in range(n)]
    for i in range(m):
        u, v = map(int, input().split())
        u -= 1; v -= 1
        graphs[u].append(v)
        graphs[v].append(u)

    que: deque[int] = deque()
    que.append(s - 1)
    dists = [-1] * n
    dists[s - 1] = 0
    while len(que) > 0:
        node = que.popleft()
        dist = dists[node]

        for neighbor_node in graphs[node]:
            # 探索済み
            if dists[neighbor_node] >= 0:
                continue

            dists[neighbor_node] = dist + 1
            que.append(neighbor_node)
    # print(filter(lambda x: x == -1, dists))
    if len(list(filter(lambda x: x == -1, dists))) > 0:
        print(-1)
    else:
        print(max(dists))


if __name__ == '__main__':
    main()
