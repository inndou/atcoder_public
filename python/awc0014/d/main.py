import heapq
import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m, t = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]
    graphs = [[] for _ in range(n)]
    for i in range(m):
        a, b, c = map(int, input().split())
        a -= 1
        b -= 1
        graphs[a].append((b, c))
        graphs[b].append((a, c))

    que = [(0, 0)]  # (dist, node)
    visited = [False] * n
    dists = [sys.maxsize] * n
    dists[0] = 0

    while len(que) > 0:
        dist, node = heapq.heappop(que)

        if visited[node]:
            continue
        visited[node] = True

        for neighbor_node, neighbor_dist in graphs[node]:
            # 距離
            if dist + neighbor_dist >= dists[neighbor_node]:
                continue

            dists[neighbor_node] = dist + neighbor_dist
            heapq.heappush(que, (dist + neighbor_dist, neighbor_node))

    if dists[t - 1] == sys.maxsize:
        print(-1)
    else:
        print(dists[t - 1] * 2)

if __name__ == '__main__':
    main()
