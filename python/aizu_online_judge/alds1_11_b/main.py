from bisect import bisect_left

n = int(input())

graphs = [ [] for _ in range(n) ]
for i in range(n):
    u, k, *vs = list(map(int, input().strip().split(' ')))
    graphs[u - 1] = vs

print(graphs)

outputs = [ [] for _ in range(n) ]
visited = [ False for _ in range(n) ]

def dfs(n: int, node: int, cnt: int):
    # 再帰完了条件
    if visited[node]:
        return cnt
    visited[node] = True

    has_node = False
    for neighbor_node in graphs[node]:
        if visited[neighbor_node - 1]:
            return cnt
        outputs[neighbor_node - 1].append(cnt)
        cnt += 1
        cnt = dfs(n, neighbor_node - 1, cnt)
        outputs[neighbor_node - 1].append(cnt)
        has_node = True

    if has_node:
        return cnt + 1
    else:
        return cnt



outputs[0].append(1)
cnt = dfs(n, 0, 2)
outputs[0].append(cnt)
print(outputs)







