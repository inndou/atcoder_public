
r, g, b, n = map(int, input().split())

# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

ans = 0
for r_num in range(n + 1):
    for g_num in range(n + 1):
        rest = n - (r * r_num + g * g_num)
        if rest >= 0 and rest <= n and rest % b == 0:
            ans += 1


print(ans)




