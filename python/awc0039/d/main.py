import heapq
import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    graphs:list[dict[int, int]] = [{} for _ in range(n)]
    for i in range(m):
        u, v, c = map(int, input().split())
        u-=1; v-=1
        if v in graphs[u]:
            graphs[u][v] = min(graphs[u][v], c)
        else:
            graphs[u][v] = c

    que:list[tuple[int, int]] = []
    heapq.heappush(que, (0, 0))
    dists = [sys.maxsize] * n
    dists[0] = 0
    visiteds = [False] * n

    while len(que) > 0:
        dist, node = heapq.heappop(que)

        if visiteds[node]:
            continue
        visiteds[node] = True

        for neighbor_node, neighbor_dist in graphs[node].items():
            # 距離
            if dists[neighbor_node] <= dist + neighbor_dist:
                continue

            dists[neighbor_node] = dist + neighbor_dist
            heapq.heappush(que, (dists[neighbor_node], neighbor_node))

    print(dists[n - 1])


if __name__ == '__main__':
    main()
