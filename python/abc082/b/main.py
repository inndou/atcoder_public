import itertools
s = input()
t = input()

s_s = itertools.permutations(s)
t_s = itertools.permutations(t)

# print(list(s_s))

# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

for s_values in s_s:
    for t_values in t_s:
        s_unite = ''.join(s_values)
        t_unite = ''.join(t_values)
        if s_unite < t_unite:
            print('Yes')
            exit()

print('No')