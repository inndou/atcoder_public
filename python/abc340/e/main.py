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

    imos = [0] * (2 * n) # 2周
    for i in range(m):
        b = b_s[i]

        # 取得
        ball_pos = b
        ball_num = dists[ball_pos]

        # imosの作成
        # 通常の円
        imos[ball_pos] -= ball_num # ボールの抜き出し
        imos[ball_pos + 1] += ball_num

        imos[ball_pos + 1] += 1
        imos[ball_pos + (ball_num % n) + 1] -= 1

        # ループの部分
        if ball_num % n == 0:
            imos[0] += ball_num // n + 1
            imos[n] -= ball_num // n + 1
        else:
            imos[0] += ball_num // n
            imos[n] -= ball_num // n

        print(imos)

        # TODO 累積和にした場合、2準目以降の抜き出しの際に数がずれているが、基本敵には上記又は下のimos_tmpでok


    # imos_tmp = [0] * (n)
    # for i in range(2 * n):
    #     imos_tmp[i % n] += imos[i]
    #
    # print(imos_tmp)

    # 累積和
    # dist_tmps = [0] * n
    # for i in range(n):
    #     if i == 0:
    #         dist_tmps[i] += imos_tmp[i]
    #     else:
    #         dist_tmps[i] += dist_tmps[(i - 1)] + imos_tmp[i]


    dist_tmps = [0] * n
    for i in range(2 * n):
        if i == 0:
            dist_tmps[i] += imos[i]
        else:
            dist_tmps[i % n] += dist_tmps[(i - 1) % n] + imos[i]

    print(dist_tmps)
    print(dists)


    # TODO フェニック木



if __name__ == '__main__':
    main()
