#include <iostream>

int main()
{
    int n, r;
    std::cin >> n, r;

    int mod = 1000000007;

    long c[n][r];
    c[0][0] = 0;
    for(int i = 1; i <= n; i++)
    {
        c[i][0] = 1;
        for(int j = 1; j < i; j ++)
        {
            c[i][j] = (c[i - 1][j] + c[i - 1][j - 1]) % mod;
        }
        c[i][i] = 1;
    }

    std::cout << c[n][r];
}