import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, k, t, c = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    imos = [0] * n
    sum = 0
    ans = 0
    for i in range(n):
        sum += imos[i]
        value = max(t - a_s[i] - sum, 0)
        ans += value
        imos[i] += value
        sum += value
        if i + k < n:
            imos[i + k] -= value

    print(ans * c)



if __name__ == '__main__':
    main()


# TODO 20260328 かなりてこづった 解答を参照
