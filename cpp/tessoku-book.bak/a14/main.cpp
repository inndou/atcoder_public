#include <iostream>
#include <map>

int main()
{
    int n, k;
    std::cin >> n >> k;
    int as[n], bs[n], cs[n], ds[n];
    for(int i = 0; i < n;  i++)
    {
        std::cin >> as[i];
    }
    for(int i = 0; i < n;  i++)
    {
        std::cin >> bs[i];
    }
    for(int i = 0; i < n;  i++)
    {
        std::cin >> cs[i];
    }
    for(int i = 0; i < n;  i++)
    {
        std::cin >> ds[i];
    }

    std::map<int, bool> abs;
    for(int i = 0; i < n;  i++)
    {
        for(int j = 0; j < n; j++)
        {
            abs[as[i] + bs[j]] = true;
        }
    }
    for(int i = 0; i < n;  i++)
    {
        for(int j = 0; j < n; j++)
        {
            if(abs.count(k - (cs[i] + ds[j])) > 0)
            {
                std::cout << "Yes" << std::endl;
                return 0;
            }
        }
    }

    std::cout << "No" << std::endl;
}

