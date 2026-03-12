import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    graphs = [{} for _ in range(n)]
    for i in range(m):
        u, v, w = map(int, input().split())
        u -= 1; v -=1
        graphs[u][v] = w

    dists = [[sys.maxsize] * n for _ in range(n)]
    for i in range(n):
        for j in range(n):
            if j in graphs[i]:
                w = graphs[i][j]
                dists[i][j] = w
                dists[j][i] = w

    print(dists)
    for i in range(n):
        dists[i][i] = 0

    for i in range(n):
        for j in range(n):
            for k in range(n):
                dists[i][j] = min(dists[i][j], dists[i][k] + dists[k][j])

    dps = [[sys.maxsize] * n for _ in range(1 << n)]
    dps[0][0] = 0
    for i in range(1 << n):
        for j in range(n):
            for k in range(n):
                if dps[i][j] == sys.maxsize:
                    continue

                if not k in graphs[j]:
                    continue

                dist = graphs[j][k]
                dps[i | 1 << j][k] = min(dps[i | 1 << j][k], dps[i][j] + dist)

    ans = min(dps[(1 << n) - 1])
    if ans == sys.maxsize:
        print(-1)
    else:
        print(ans)

    print(dps)

if __name__ == '__main__':
    main()
