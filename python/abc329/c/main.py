import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    s = input()
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    dists = {}
    char_pre = ''
    char_cur = ''
    cnt = 0
    for i in range(n):
        char_cur = s[i]
        if char_cur == char_pre:
            cnt += 1
        else:
            cnt = 1
            # if char_cur in dists:
            #     dists[char_cur] = max(dists[char_cur], cnt)
            # else:
            #     dists[char_cur] = cnt

        if char_cur in dists:
            dists[char_cur] = max(dists[char_cur], cnt)
        else:
            dists[char_cur] = cnt

        char_pre = char_cur

    ans = 0
    for i in dists:
        ans += dists[i]

    print(ans)



if __name__ == '__main__':
    main()
