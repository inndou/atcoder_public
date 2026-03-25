import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")




def main() -> None:
    s = input()
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]
    n = len(s)
    ans = 0
    for i in range(n):
        j = 0
        while 0 <= i - j - 1 and i + j < n and s[i] == s[i + j]:
            if int(s[i - j - 1]) == int(s[i + j]) - 1:
                ans += 1
                j += 1
            else:
                break

    print(ans)




if __name__ == '__main__':
    main()
