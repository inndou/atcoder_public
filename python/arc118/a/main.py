import math

t, n = map(int, input().split())


positive_sims = []

negative_set = set()
for i in range(1, 101 + t):
    negative_set.add(i)

for i in range(1, 101):
    total = math.floor(((100 + t) * i) / 100)
    positive_sims.append(total)
    negative_set.remove(total)

negative_sims = []
for i in negative_set:
    negative_sims.append(i)

# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

rest_num = n % len(negative_sims)
if rest_num == 0:
    part_num = n // len(negative_sims) - 1
else:
    part_num = n // len(negative_sims)

ans = part_num * (100 + t) + negative_sims[rest_num - 1]


print(ans)
