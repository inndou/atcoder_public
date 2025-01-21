#include <iostream>
#include <queue>

int main()
{
    int q;
    std::cin >> q;

    std::queue<std::string> names;
    for(int i = 0; i < q; i++)
    {
        int query;
        std::cin >> query;

        if(query == 1)
        {
            std::string x;
            std::cin >> x;
            names.push(x);
        } else if(query == 2) {
            std::string hoge;
            hoge = names.front();
            std::cout << hoge << std::endl;
        } else {
            names.pop();
        }
    }
}



