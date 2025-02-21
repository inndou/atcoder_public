import sys

x, y, z = map(int, input().split())
s = input().strip()
#a_s = input().split()
#a_s = []
#for i in range(n):
#    a_s.append(input().split())

# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

dps = [[sys.maxsize] * 2 for i in range(len(s) + 1)]
dps[0][0] = 0
dps[0][1] = z
for i in range(1, len(s) + 1):
    for cap_flag in range(2): # 0: capなし
        char = s[i - 1]
        # print(char)
        # press key
        if char == 'a':
            if cap_flag == 0:
                dps[i][0] = min(dps[i - 1][0] + x, dps[i][0]) # key
                dps[i][1] = min(dps[i - 1][0] + y + z, dps[i][1]) # cap + shift + key
            else:
                dps[i][1] = min(dps[i - 1][1] + y, dps[i][1]) # shift + key
                dps[i][0] = min(dps[i - 1][1] + x + z, dps[i][0]) # cap + key
        elif char == 'A':
            if cap_flag == 0:
                dps[i][0] = min(dps[i - 1][0] + y, dps[i][0]) # shift * key
                dps[i][1] = min(dps[i - 1][0] + x + z, dps[i][1]) # cap + key
            else:
                dps[i][1] = min(dps[i - 1][1] + x, dps[i][1]) # key
                dps[i][0] = min(dps[i - 1][1] + y + z, dps[i][0]) # cap + shift + key

print(min(dps[len(s)]))
# print(min(*dps[len(s) + 1]))