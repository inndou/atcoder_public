import heapq
import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m, k = map(int, input().split())
    h_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    graphs: list[dict[int, int]] = [{} for i in range(n)]
    for i in range(m):
        u, v = map(int, input().split())
        u -= 1
        v -= 1
        if abs(h_s[u] - h_s[v]) <= k:
            graphs[u][v] = abs(h_s[u] - h_s[v])

    print(graphs)

    que: list[tuple[int, int]] = []
    heapq.heappush(que, (0, 0))
    dists = [-1] * n
    dists[0] = 0
    visiteds = [False] * n

    while len(que) > 0:
        dist, node = heapq.heappop(que)

        if visiteds[node]:
            continue
        visiteds[node] = True

        for neighbor_node, neighbor_dist in graphs[node].items():
            print(neighbor_node, neighbor_dist)






if __name__ == '__main__':
    main()
