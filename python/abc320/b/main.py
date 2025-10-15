import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")

def main() -> None:
    # n = int(input())
    s = input()
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    ans = 0
    for i in range(len(s)):
        for j in range(i, len(s) + 1):
            if s[i:j] == s[i:j][::-1]:
                ans = max(ans, j - i)

    print(ans)

if __name__ == '__main__':
    main()
