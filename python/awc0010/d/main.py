import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n, k = map(int, input().split())
    h_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    h_s.sort(key=lambda x: -x)
    cnt = 0
    ans = 0
    for i in range(n):
        if cnt < k:
            ans += 1
        else:
            ans += h_s[i]

        cnt += 1

    print(ans)


if __name__ == '__main__':
    main()
