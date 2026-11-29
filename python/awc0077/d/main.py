import heapq
import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    s, t, p = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    graphs: list[dict[int, int]] = [{} for _ in range(n)]
    for i in range(m):
        u, v, w = map(int, input().split())
        u -= 1
        v -= 1
        graphs[u][v] = w
        graphs[v][u] = w

    safes = [sys.maxsize] * n
    safes[p - 1] = 0
    que: list[tuple[int, int]]  = []
    heapq.heappush(que, (0, p - 1))
    visited = [False] * n

    while len(que) > 0:
        safe, node = heapq.heappop(que)

        if visited[node]:
            continue
        visited[node] = True

        for neighbor_node, neighbor_safe in graphs[node].items():

            if safes[neighbor_node] < safe + neighbor_safe:
                continue

            safes[neighbor_node] = safe + neighbor_safe
            heapq.heappush(que, (safe + neighbor_safe, neighbor_node))

    # print(safes)
    que = []
    heapq.heappush(que, (-safes[s - 1], s - 1))
    visited = [False] * n
    while len(que) > 0:
        min_safe, node = heapq.heappop(que)
        min_safe = -min_safe

        if node == t - 1:
            if min_safe == sys.maxsize:
                print('INF')
            else:
                print(min_safe)
            return

        if visited[node]:
            continue
        visited[node] = True

        for neighbor_node, _ in graphs[node].items():
            neighbor_safe = safes[neighbor_node]

            # if safes[neighbor_node] > min(min_safe, neighbor_safe):
            #     continue
            #
            heapq.heappush(que, (-min(min_safe, neighbor_safe), neighbor_node))

if __name__ == '__main__':
    main()
