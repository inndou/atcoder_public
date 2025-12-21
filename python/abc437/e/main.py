import heapq
import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    #a_s = [input().split() for _ in range(n)]

    graphs = [[] for _ in range(n + 1)]
    for i in range(n):
        x, y = map(int, input().split())
        graphs[x].append([i + 1, y])

    # print(graphs)

    que = []
    heapq.heappush(que, ([0], 0))
    visited = [False] * (n + 1)
    dists = [[]] * (n + 1)

    routes = []
    while len(que) > 0:
        _, node = heapq.heappop(que)
        dist = dists[node]

        if visited[node]:
            continue
        visited[node] = True

        dists[node] = [-1] # MLE防止

        routes.append(node)

        for neighbor_node, neighbor_dist in graphs[node]:
            # 距離の比較
            dist_new = dist + [neighbor_dist]

            if dists[neighbor_node] != [] and dists[neighbor_node] <= dist_new:
                continue

            dists[neighbor_node] = dist_new
            heapq.heappush(que, (dist_new, neighbor_node))

    # print(dists)
    print(*routes[1:])



if __name__ == '__main__':
    main()
