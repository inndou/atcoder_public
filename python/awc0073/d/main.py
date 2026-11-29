import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m, k = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]
    graphs: list[list[int]] = [[sys.maxsize for j in range(m)] for i in range(m)]
    for i in range(k):
        u, v, w = map(int, input().split())
        u -= 1
        v -= 1
        graphs[u][v] = w
        graphs[v][u] = w

    for i in range(m):
        graphs[i][i] = 0

    for i in range(m):
        for x in range(m):
            for y in range(m):
                graphs[x][y] = min(graphs[x][y], graphs[x][i] + graphs[i][y])

    ans = 0
    for i in range(n):
        s, t = map(int, input().split())
        s -= 1
        t -= 1
        dist = graphs[s][t]
        # print(dist)
        ans += dist

    # print(graphs)
    print(ans)


if __name__ == '__main__':
    main()
