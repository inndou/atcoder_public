from bisect import bisect_left

#n = int(input())
n, m, p = map(int, input().split())
a_s = list(map(int, input().split()))
b_s = list(map(int, input().split()))
#a_s = []
#for i in range(n):
#    a_s.append(input().split())

a_s.sort()
b_s.sort()

# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

a_cums: list[int] = []
a_cums.append(0)
for i in range(1, n + 1):
    a_cums.append(a_cums[i - 1] + a_s[i - 1])

b_cums: list[int] = []
b_cums.append(0)
for i in range(1, m + 1):
    b_cums.append(b_cums[i - 1] + b_s[i - 1])


ans: int = 0
for b_pos, b_value in enumerate(b_s):
    a_pos: int = bisect_left(a_s, p - b_value)
    # aの合計
    a_sum: int = a_cums[a_pos]
    # bの合計
    b_sum: int = b_value * a_pos

    # 残り
    rest_len: int = n - a_pos
    rest_sum: int = rest_len * p

    ans += a_sum + b_sum + rest_sum

print(ans)





