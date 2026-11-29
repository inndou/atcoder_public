import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    a_s = list(map(int, input().split()))
    d_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    a_s.sort(key=lambda x: -x)
    d_s.sort(key=lambda x: -x)

    ans = 0
    for i in range(m):
        if a_s[i] >= d_s[i]:
            ans += a_s[i] - d_s[i]
        else:
            print(-1)
            exit()

    print(ans)

if __name__ == '__main__':
    main()
