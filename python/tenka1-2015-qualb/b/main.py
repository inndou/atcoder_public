
import pydevd_pycharm
pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)
a = [100, 100, 200]
for i in range(3, 20):
    a.append(a[i - 1] + a[i - 2] + a[i - 3])

print(a[19])
