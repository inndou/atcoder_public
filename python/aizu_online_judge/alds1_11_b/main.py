n = int(input())

# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

graphs = [ [] for _ in range(n) ]
for i in range(n):
    u, k, *vs = list(map(int, input().strip().split(' ')))
    for v in vs:
        graphs[u - 1].append(v)

for i in range(n):
    graphs[i].sort()

outputs = [ [] for _ in range(n) ]
visited = [ False for _ in range(n) ]

def dfs(n: int, node: int, cnt: int):
    # 再帰完了条件
    if visited[node]:
        return cnt
    visited[node] = True

    outputs[node].append(cnt)
    cnt += 1
    for neighbor_node in graphs[node]:
        cnt = dfs(n, neighbor_node - 1, cnt)

    outputs[node].append(cnt)
    return cnt + 1

cnt = 1
for key, value in enumerate(visited):
    if not value:
        cnt = dfs(n, key, cnt)

for key, values in enumerate(outputs):
    print(key + 1, *values)








