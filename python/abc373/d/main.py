import sys
from collections import deque

#n = int(input())
n, m = map(int, input().split())
#a_s = input().split()
graphs: list[dict] = [{} for _ in range(n)]
for i in range(m):
   u, v, w = map(int, input().split(' '))
   graphs[u - 1][v - 1] = w
   graphs[v - 1][u - 1] = -w


node_numbers: list[int] = [-1] * n
node_numbers[0] = 0
visiteds: list[bool] = [False] * n


for i in range(n):
    if visiteds[i]:
        continue

    visiteds[i] = True

    que = deque()
    que.append(i)

    while len(que) > 0:
        node: int = que.popleft()
        node_number: int = node_numbers[node]

        for neighbor_node, weight in graphs[node].items():
            # 探索済み
            if visiteds[neighbor_node] == True:
                continue

            visiteds[neighbor_node] = True
            que.append(neighbor_node)
            node_numbers[neighbor_node] = node_number + weight

max_value = -sys.maxsize
min_value = sys.maxsize
for i in node_numbers:
    max_value = max(min_value, i)
    min_value = min(min_value, i)

gap = 0
if max_value > 10 ** 18:
    gap = max_value - 10 ** 18
elif min_value < - 10 ** 18:
    gap = max_value + 10 ** 18


for key, value in enumerate(node_numbers):
    node_numbers[key] = value - gap


print(*node_numbers)





