import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    a_max = -sys.maxsize
    for i in range(n):
        a_max = max(a_max, a_s[i])

    ans = 0
    has_ans = False
    for i in range(n):
        if a_s[i] == a_max:
            if has_ans:
                print(-1)
                return
            ans = i + 1
            has_ans = True
    print(ans)



if __name__ == '__main__':
    main()
