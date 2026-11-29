import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, k = map(int, input().split())
    t_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    t_sum = sum(t_s[:k])
    t_sum_max = -1
    t_sum_max = max(t_sum, t_sum_max)
    for i in range(n - k):
        t_sum -= t_s[i]
        t_sum += t_s[i + k]
        t_sum_max = max(t_sum, t_sum_max)

    print((t_sum_max * 1000 + k - 1) // k)



if __name__ == '__main__':
    main()
