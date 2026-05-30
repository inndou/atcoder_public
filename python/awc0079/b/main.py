import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, k = map(int, input().split())
    tp_s = list(map(int, input().split()))
    c_s = list(map(int, input().split()))
    # a_s = [input().split() for _ in range(n)]

    c_sum = sum(c_s)
    ans = c_sum
    for i in range(0, k * 2, 2):
        t = tp_s[i]
        p = tp_s[i + 1]
        if c_sum >= t:
            # print(t, p)
            # print('hoge')
            # print(c_sum * p)
            ans = (c_sum * (100 - p) + 99) // 100

    print(ans)


if __name__ == '__main__':
    main()
