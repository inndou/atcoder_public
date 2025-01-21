#include <iostream>
#include <map>

int main()
{
    int q;
    std::cin >> q;

    std::map<std::string, int> students;
    for(int i = 0; i < q; i++)
    {
        int query;
        std::cin >> query;
        if(query == 1)
        {
            std::string x;
            int y;
            std::cin >> x >> y;

            students[x] = y;
        } else
        {
            std::string x;
            std::cin >> x;

            std::cout << students[x] << std::endl;
        }
    }
}


