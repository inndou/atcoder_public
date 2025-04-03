
n, q = map(int, input().split())

x_poses = {}
pos_xs = {}
for i in range(n):
    x_poses[i + 1] = i + 1
    pos_xs[i + 1] = i + 1


for i in range(q):
    x = int(input())

    # 特定
    pos = x_poses[x]
    if pos == n:
        target_pos = pos - 1
    else:
        target_pos = pos + 1

    target = pos_xs[target_pos]

    # 入れ替え
    x_poses[x] = target_pos
    x_poses[target] = pos

    pos_xs[pos] = target
    pos_xs[target_pos] = x

    x_poses[x], x_poses[target] = x_poses[target], x_poses[x]
    pos_xs[x], pos_xs[target] = pos_xs[target], pos_xs[x]

ans = [pos_xs[i] for i in range(1, n+1)]
print(*ans)


# n, q = map(int, input().split())
#
# x_to_pos = {}
# pos_to_x = {}
#
# for i in range(1, n+1):
#     x_to_pos[i] = i
#     pos_to_x[i] = i
#
# for _ in range(q):
#     x = int(input())
#     pos = x_to_pos[x]
#
#     if pos == n:
#         target_pos = pos - 1
#     else:
#         target_pos = pos + 1
#
#     adj_x = pos_to_x[target_pos]
#
#     x_to_pos[x]     = target_pos
#     x_to_pos[adj_x] = pos
#
#     pos_to_x[pos]        = adj_x
#     pos_to_x[target_pos] = x
#
# ans = [pos_to_x[i] for i in range(1, n+1)]
# print(*ans)



# key_values = list(range(n))
# value_keys = list(range(n))
#
# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)
#
# for _ in range(q):
#     x = int(input()) - 1
#
#     if x == n - 1:
#         key_values[x], key_values[x - 1] = key_values[key_values[x - 1]], key_values[key_values[x]]
#     else:
#         key_values[x], key_values[x + 1] = key_values[key_values[x + 1]], key_values[key_values[x]]
#
# print(*key_values)

