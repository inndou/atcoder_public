import os
import sys
from bisect import bisect_left, bisect_right

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    a_s = list(map(int, input().split()))
    # a_s = [input().split() for _ in range(n)]


    a_s.sort(key = lambda x : x)
    # print(n, m, a_s)
    ans = -1
    for i in range(n):
        a = a_s[i]
        j = bisect_left(a_s, a + m)
        # print('test', j, i)
        # print(j - i)
        ans = max(ans, j - i)
    print(ans)



if __name__ == '__main__':
    main()
