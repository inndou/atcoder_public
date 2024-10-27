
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
    local_visited = set()
    loops = []
    while True:
        node_to = a_s[node_from] - 1

        local_visited.add(node_from)
        loops.append(node_from + 1)
        if node_to in local_visited : # TODO この部分で補足できていない
            # bingo
            # loops.append(node_to + 1)
            ans = []
            has_node = False
            for i in loops:
                if i == node_to + 1:
                    has_node = True
                if has_node == True:
                    ans.append(i)

            print(len(ans))
            print(*ans)
            exit()

        if node_to in visited:
            break

        visited.add(node_from)
        node_from = node_to

    print('error')

print(a_s)

