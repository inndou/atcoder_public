import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]
    xys = [[] for i in range(n)]
    for i in range(n):
        x, y = list(map(int, input().split()))
        xys[i] = [x, y]

    dps = [[sys.maxsize] * n for _ in range(1 << n)] # 初期どうする
    dps[0][0] = 0
    # print(dps)
    for i in range((1 << n)):
        for node_pre in range(n):
            for node_cur in range(n):
                # 同一node
                if node_cur == node_pre:
                    continue

                # 未探索
                if (i & (1 << node_cur)) == 0:
                    dist = (xys[node_cur][0] - xys[node_pre][0]) ** 2 + (xys[node_cur][1] - xys[node_pre][1]) ** 2
                    dps[i | 1 << node_cur][node_cur] = min(dps[i | 1 << node_cur][node_cur], dps[i][node_pre] + dist)
    # print(dps[(1 << n) - 1])
    print(dps[(1 << n) - 1][0])

if __name__ == '__main__':
    main()
