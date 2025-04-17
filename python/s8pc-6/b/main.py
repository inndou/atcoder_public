import pandas as pd

def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    #a_s = input().split()
    ab_s = [list(map(int, input().split())) for _ in range(n)]
    # print(ab_s)
    df_tmp = pd.DataFrame(ab_s)
    median_a = df_tmp[0].median().astype(int)
    df_tmp['a'] = abs(df_tmp[0] - median_a)
    # print(median_a)
    # print(df_tmp['a'].sum())
    median_b = df_tmp[1].median().astype(int)
    df_tmp['b'] = abs(df_tmp[1] - median_b)
    # print(median_b)
    # print(df_tmp['b'].sum())
    df_tmp['c'] = abs(df_tmp[0] - df_tmp[1])
    # print(df_tmp['c'].sum())

    print(df_tmp['a'].sum() + df_tmp['b'].sum() + df_tmp['c'].sum())


if __name__ == '__main__':
    main()
