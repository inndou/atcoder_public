import heapq
import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m, k = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    graphs = [{} for _ in range(n)]
    for i in range(m):
        u, v, t = map(int, input().split())
        u -= 1; v -= 1
        if v in graphs[u]:
            graphs[u][v] = min(t, graphs[u][v])
        else:
            graphs[u][v] = t
        if v in graphs[v]:
            graphs[v][u] = min(t, graphs[v][u])
        else:
            graphs[v][u] = t

    p_s = list(map(int, input().split()))
    p_s = [*p_s, n]
    # print(p_s)

    p_pre = 0
    ans = 0
    for p in p_s:
        que = []
        heapq.heappush(que, (0, p_pre))
        dists = [sys.maxsize] * n
        dists[p_pre] = 0
        visiteds = [False] * n
        while(len(que) > 0):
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

        # print(dists)
        if dists[p - 1] == sys.maxsize:
            print(-1)
            exit()
        ans += dists[p - 1]
        p_pre = p - 1

    print(ans)

if __name__ == '__main__':
    main()

# 20260310 TODO 同じノードに張られた辺は、先に処理して置く
