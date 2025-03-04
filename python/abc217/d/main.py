from bisect import bisect_left

l, q = map(int, input().split())


cuts = []
for i in range(q):
    c, x = map(int, input().split())

    if c == 1:
        cuts.append(x)
    else:
        if len(cuts) == 0:
            print(l)
        else:
            cuts.sort()
            cut_left_idx = bisect_left(cuts, x)
            if cut_left_idx == 0: # 一番左のとき
                print(cuts[cut_left_idx])
            elif cut_left_idx == len(cuts): # 一番右のとき
                print(l - cuts[cut_left_idx - 1])
            else:
                # import pydevd_pycharm
                # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

                cut_left = cuts[cut_left_idx - 1]
                cut_right = cuts[cut_left_idx]
                print(cut_right - cut_left)




# fronts = [i - 1 for i in range(l)]
# backs = [i + 1 for i in range(l)]
# fronts[0] = -1
# backs[l - 1] = -1
#
#
# for i in range(q):
#     c, x = map(int, input().split())
#
#     if c == 1:
#         fronts[x] = -1
#         backs[x - 1] = -1
#     else:
#         front = x - 1
#         front_count = 1
#         while fronts[front] != -1:
#             front -= 1
#             front_count += 1
#
#         back = x - 1
#         back_count = 0
#         while backs[back] != -1:
#             back += 1
#             back_count += 1
#
#         print(front_count + back_count)

# print(fronts)
# print(backs)


