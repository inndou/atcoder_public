import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    orders = sorted(range(m), key=lambda x: -a_s[x])

    scores = [i + 1 for i in range(n)]
    s_s = [''] * n
    for i in range(n):
        s = input()
        s_s[i] = s
        # 現在のスコア
        for j in range(m):
            if s[j] == 'o':
                scores[i] += a_s[j]

    score_max = max(scores)

    # 追加する数
    for i in range(n):
        # TODO 二分探索は必須ではない
        score = scores[i]
        s = s_s[i]
        j = 0
        ans = 0
        while score < score_max:
            order = orders[j]
            if s[order] == 'x':
                score += a_s[order]
                ans += 1
            j += 1

        print(ans)

if __name__ == '__main__':
    main()
