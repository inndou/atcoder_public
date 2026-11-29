import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m, k = map(int, input().split())
    h_s = list(map(int, input().split()))
    p_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    h_s.sort()
    p_s.sort(reverse=True)
    # print(h_s)
    # print(p_s)

    ans = 0
    for i in range(n):
        if k >= (h_s[i] + p_s[0] - 1) // p_s[0]:
            ans += 1
            k -= (h_s[i] + p_s[0] - 1) // p_s[0]

    print(ans)


if __name__ == '__main__':
    main()
