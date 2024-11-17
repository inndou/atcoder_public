
n, q = map(int, input().split())

key_values = list(range(n))
value_keys = list(range(n))

import pydevd_pycharm
pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

for _ in range(q):
    x = int(input()) - 1

    if x == n - 1:
        key_values[x], key_values[x - 1] = key_values[key_values[x - 1]], key_values[key_values[x]]
    else:
        key_values[x], key_values[x + 1] = key_values[key_values[x + 1]], key_values[key_values[x]]

print(*key_values)

