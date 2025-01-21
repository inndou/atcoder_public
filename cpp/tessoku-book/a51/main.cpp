#include <iostream>
#include <stack>

int main()
{
    int q;
    std::cin >> q;

    std::stack<std::string> titles;
    for(int i = 0; i < q; i++)
    {
        int query;
        std::cin >> query;

        if(query == 1)
        {
            std::string x;
            std::cin >> x;
            titles.push(x);
        } else if(query == 2) {
            std::string hoge;
            hoge = titles.top();
            std::cout << hoge << std::endl;
        } else {
            titles.pop();
        }
    }
}