from collections import deque

#n = int(input())
L, n1, n2  = map(int, input().split())
#a_s = input().split()
keys = []
n1_s = {}
n1_que = deque()
n1_len = 0
n1_keys = set()
for i in range(n1):
    v, l = map(int, input().split())
    n1_s[v] = l
    keys.append(n1_len)
    n1_keys.add(n1_len)
    n1_que.append(v)
    n1_len += l
n2_s = {}
n2_que = deque()
n2_len = 0
n2_keys = set()
for i in range(n2):
    v, l = map(int, input().split())
    n2_s[v] = l
    keys.append(n2_len)
    n2_keys.add(n2_len)
    n2_que.append(v)
    n1_len += l
    n2_len += l

keys = list(set(keys))
keys.sort()

# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)
key_pre = -1
ans = 0
is_sale = False
for key in keys:
    if is_sale == True:
        ans += key - key_pre
        # print(ans)

    if(key in n1_keys):
        # print('n1:', key)
        v1 = n1_que.popleft()

    if(key in n2_keys):
        # print('n2:', key)
        v2 = n2_que.popleft()

    if v1 == v2:
        # print(v1)
        is_sale = True
    else:
        is_sale = False

    key_pre = key

# print(l)
# print(key_pre)
if is_sale == True:
    ans += L - key_pre
print(ans)


