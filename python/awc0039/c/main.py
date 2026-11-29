import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, k = map(int, input().split())
    a_s = list(map(int, input().split()))
    b_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    start = 0
    end = 0
    a_sum = 0
    b_sum = 0
    ans = 0
    while start < n:
        while end < n and b_sum + b_s[end] <= k:
            a_sum += a_s[end]
            b_sum += b_s[end]
            ans = max(ans, a_sum)
            end += 1

        if end <= start:
            end += 1
        else:
            a_sum -= a_s[start]
            b_sum -= b_s[start]
            pass

        start += 1

    print(ans)



if __name__ == '__main__':
    main()
