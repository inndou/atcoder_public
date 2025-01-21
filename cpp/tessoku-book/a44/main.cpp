#include <iostream>

int main()
{
    int n, q;
    std::cin >> n >> q;

    int as[n];
    for(int i = 0; i < n; i++)
    {
        as[i] = i;
    }

    bool rev = false;
    for(int i = 0; i < q; i++)
    {
        int query;
        std::cin >> query;


        if(query == 1)
        {
            int x, y;
            std::cin >> x >> y;

            if(rev == true)
            {
                as[n - x] = y - 1;
            } else
            {
                as[x - 1] = y - 1;
            }
        } else if(query == 2)
        {
            rev = !rev;
        } else
        {
            int x;
            std::cin >> x;

            if(rev == true)
            {
                std::cout << as[n - x] + 1 << std::endl;
            } else
            {
                std::cout << as[x - 1] + 1 << std::endl;
            }
        }
    }
}
