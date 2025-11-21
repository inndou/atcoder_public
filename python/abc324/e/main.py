import bisect
import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, t = input().split()
    # print(t)
    t_len = len(t)
    dist_forwards = [0] * int(n)
    dist_backwords = [0] * int(n)
    for i in range(int(n)):
        s = input()
        s_len = len(s)
        index = 0
        for j in range(s_len): # abba
            if s[j] == t[index]:
                dist_forwards[i] += 1
                index += 1
                if index > t_len - 1:
                    break
        index = t_len - 1
        for j in range(s_len)[::-1]: # abba 逆
            if s[j] == t[index]:
                dist_backwords[i] += 1
                index -= 1
                if index < 0:
                    break

    dist_backwords.sort()
    # print(*dist_forwards)
    # print(*dist_backwords)
    ans = 0
    for i in range(int(n)):
        dist_forward = dist_forwards[i]
        index = bisect.bisect_left(dist_backwords, t_len - dist_forward)
        # print(dist_forward, index)
        ans += (int(n) - index)

    print(ans)

# bisect.bisect_left(dist_forwards, t)
    # print(*dist_backwords)

    # 二分探索




    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

if __name__ == '__main__':
    main()
