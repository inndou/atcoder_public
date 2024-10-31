
n, m = map(int, input().split())

graphs = {}
v1s = [0] * n
for i in range(m):
    v1, v2 = map(int, input().split())

    if v1 - 1 in graphs:
        graphs[v1 - 1].append(v2 - 1)
    else:
        graphs[v1 - 1] = [v2 - 1]

    if v2 - 1 in graphs:
        graphs[v2 - 1].append(v1 - 1)
    else:
        graphs[v2 - 1] = [v1 - 1]

    v1s[v1 - 1] += 1
    v1s[v2 - 1] += 1

start = 0
only_count = 0
for key, value in enumerate(v1s):
    if value == 0:
        print('No')
        exit()
    elif value == 1:
        only_count += 1
        start = key

if only_count != 2:
    print('No')
    exit()

# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)


node_prev = -1
node = start
checked = set()
for i in range(n):
    nodes = graphs[node]
    node_tmp = node

    # 途切れた場合、抜け出す
    if i == 0 or i == n - 1:
        if len(nodes) != 1:
            print('No')
            exit()

        node = nodes[0]
        if i == n - 1:
            continue

    else:
        if len(nodes) != 2:
            print('No')
            exit()

        x, y = nodes
        if x == node_prev:
            node = y
        elif y == node_prev:
            node = x
        else:
            print('No')
            exit()

    # 同じモノがあった場合、抜け出す
    if node in checked:
        print('No')
        exit()

    node_prev = node_tmp
    checked.add(node)

print('Yes')



