import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    a_s = list(map(int, input().split()))
    b_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    dists = [0] * (n)
    for i in range(n):
        a = a_s[i]
        dists[a - 1] = a

    print(*dists)

    imos = [0] * (n + 1) # 0の場合のループの切り替えを楽にするためにn+1 TODO 実際はどう?
    for i in range(m):
        b = b_s[i]

        # 取得
        ball_pos = b % n
        ball_num = dists[ball_pos]

        # imosの作成
        imos[ball_pos] -= ball_num
        imos[(ball_pos + 1) % n] += ball_num

        imos[(ball_pos + 1) % n] += 1
        imos[(ball_pos + ball_num + 1) % n] -= 1

        print(imos)
        # 累積和


    # distの作成


if __name__ == '__main__':
    main()
