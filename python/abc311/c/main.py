
n = input()
a_s = list(map(int, input().split()))

visited = set()
for i in range(len(a_s)):
    start_node = i

    if start_node in visited:
        continue

    # import pydevd_pycharm
    # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

    node_from = start_node
    loops = []
    while node_from in range(len(a_s)):
        node_to = a_s[node_from] - 1
        visited.add(node_to)
        loops.append(node_from + 1)
        if node_to == start_node:
            # bingo
            print(len(loops))
            print(*loops)
            exit()

        node_from = node_to

    print('error')

print(a_s)

