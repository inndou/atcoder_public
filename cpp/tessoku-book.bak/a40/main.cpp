#include <iostream>
#include <map>

long long factorial(int n)
{
    int ans = 1;
    for(int i = 1; i <= n; i++)
    {
        ans *= i;
    }
    return ans;
}

int main()
{
    int n;
    std::cin >> n;

    std::map<int, int> dists;
    for(int i = 0; i < n; i++)
    {
        int a;
        std::cin >> a;
        if(dists.count(a) == 0)
        {
            dists[a] = 1;
        } else
        {
            dists.at(a)++;
        }
    }

    long long ans = 0;
    for(int i = 1; i <= 100; i++)
    {
        if(dists.count(i) != 0)
        {
            const int r = dists.at(i);
            if(r >= 3)
            {
                ans += factorial(r) / (factorial(r - 3) * factorial(3));
            }
        }
    }

    std::cout << ans << std::endl;
}

