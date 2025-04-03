#include <iostream>


int main()
{
	int n;
	std::cin >> n;

	std::string s;
	while (n > 0)
	{
		s = std::to_string(n % 2) + s;
		n = (n / 2);
	}

	std::cout << s.insert(0, 10 - s.size(), '0')  << std::endl;
}

