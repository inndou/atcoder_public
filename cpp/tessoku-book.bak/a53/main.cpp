#include <iostream>
#include <queue>

int main()
{
    int q;
    std::cin >> q;

    std::priority_queue<int> prices;
    for(int i = 0; i < q; i++)
    {
        int query;
        std::cin >> query;

        if(query == 1)
        {
            int x;
            std::cin >> x;
            prices.push(-x);
        } else if(query == 2) {
            int hoge;
            hoge = -prices.top();
            std::cout << hoge << std::endl;
        } else {
            prices.pop();
        }
    }
}

