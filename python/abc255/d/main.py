from bisect import bisect_right, bisect_left

#n = int(input())
n, q = map(int, input().split())
a_s = map(int, input().split())
# a_s = []

a_s = sorted(a_s)

dist_rights = [0] * (n + 1)
for i in range(1, len(a_s) + 1):
    dist_rights[i] = dist_rights[i - 1] + a_s[i - 1]
dist_lefts = [0] * (n + 1)
for i in range(len(a_s), 0, -1):
    dist_lefts[i - 1] = dist_lefts[i] + a_s[i - 1]

# 二分探索
for i in range(q):
    x = int(input())
    left = bisect_left(a_s, x)
    ans1 = (left * x - dist_rights[left])
    ans2 = (dist_rights[n] - x * n + ans1)
    print(ans1 + ans2)

