
# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

n = int(input())
c_s = list(map(int, input().split()))
q = int(input())

print(c_s)

odds = []
for i in range(q):
    queries = input().split()

    if queries[0] == '1':
        x = int(queries[1])
        a = int(queries[2])

        if c_s[x - 1] > 0:
            c_s[x - 1] -= 1

    elif queries[0] == '2':
        a = int(queries[1])


    elif queries[0] == '3':
        a = int(queries[1])




# n = input()
# ccs = list(map(int, input().split()))
#
# q = int(input())
#
#
#
# odd_min = sys.maxsize
# even_min = sys.maxsize
# odd_number = 0
# even_number = 0
# for key, value in enumerate(ccs):
#     if (key + 1) % 2 == 0:
#         even_min = min(even_min, value)
#         even_number +=  1
#     else:
#         odd_min = min(odd_min, value)
#         odd_number += 1
#
# single_sell = 0
# even_sell = 0
# odd_sell = 0
# for _ in range(q):
#     query = input()
#     queries = query.split(' ')
#
#     # クエリ
#     if queries[0] == '1':
#         x = int(queries[1])
#         a = int(queries[2])
#
#         # 偶数・奇数
#         if x % 2 == 0:
#             if ccs[x - 1] - a - even_sell >= 0:
#                 ccs[x - 1] -= a # この部分でeven_minを引いていたのでerrorになっていた
#                 even_min = min(even_min, ccs[x - 1])
#                 single_sell += a
#         else:
#             if ccs[x - 1] - a - odd_sell >= 0:
#                 ccs[x - 1] -= a # この部分でeven_minを引いていたのでerrorになっていた
#                 odd_min = min(odd_min, ccs[x - 1])
#                 single_sell += a
#
#     elif queries[0] == '2':
#         a = int(queries[1])
#
#         if odd_min - a >= 0:
#             # 奇数
#             odd_min = odd_min - a
#             odd_sell = odd_sell + a
#     else:
#         a = int(queries[1])
#
#         if even_min - a >= 0 and odd_min - a >= 0 :
#             # 偶数
#             even_min = even_min - a
#             even_sell = even_sell + a
#             # 奇数
#             odd_min = odd_min - a
#             odd_sell = odd_sell + a
#
# # 販売する枚数
# print(single_sell + odd_number * odd_sell + even_number * even_sell)





































