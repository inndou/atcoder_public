import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, t = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    ans = 0
    for i in range(t):
        s_s: list[int] = list(map(int, input().split()))
        s_s.sort(key=lambda x: -x)
        if s_s[0] >= s_s[1] * 2:
            ans += 1
    print(ans)


if __name__ == '__main__':
    main()
