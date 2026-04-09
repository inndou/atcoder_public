# import sys
# from functools import lru_cache
#
# sys.setrecursionlimit(10**7)
#
# def main():
#     n = int(input())
#     h_s = list(map(int, input().split()))
#
#     @lru_cache(None)
#     def dp(i):
#         if i == 0:
#             return 0
#
#         # i-1 から来る
#         res = dp(i - 1) + abs(h_s[i] - h_s[i - 1])
#
#         # i-2 から来る
#         if i >= 2:
#             res = min(res, dp(i - 2) + abs(h_s[i] - h_s[i - 2]))
#
#         return res
#
#     print(dp(n - 1))
#
#
#if __name__ == '__main__':
#    main()

import sys
from functools import lru_cache

sys.setrecursionlimit(10**7)

def main():
    n = int(input())
    h_s = list(map(int, input().split()))

    @lru_cache(None)
    def dp(i):
        if i == 0:
            return 0

        res = dp(i - 1) + abs(h_s[i] - h_s[i - 1])
        if i >= 2:
            res = min(res, dp(i - 2) + abs(h_s[i] - h_s[i - 2]))

        return res

    print(dp(n - 1))


if __name__ == '__main__':
    main()