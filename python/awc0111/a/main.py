import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m, k = map(int, input().split())
    #a_s = [input().split() for _ in range(n)]

    ans = 0
    for i in range(n):
        s_s = list(map(int, input().split()))
        s_s.sort()
        if len(s_s) >= 3:
            target = s_s[1:len(s_s) - 1]
            score = sum(target) // len(target)
        else:
            score = sum(s_s) // len(s_s)

        if score < k:
            ans += 1
    print(ans)

if __name__ == '__main__':
    main()
