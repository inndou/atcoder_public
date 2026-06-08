import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")

def main() -> None:
    # n = int(input())
    n, k = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    a_s.sort(reverse=True)
    if k % 2 == 0:
        ans = (k // 2) * (a_s[0] + a_s[1])
    else:
        ans = (k // 2) * (a_s[0] + a_s[1]) + a_s[0]
    print(ans)

if __name__ == '__main__':
    main()
