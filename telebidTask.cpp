#include <bits/stdc++.h>// Online C++ compiler to run C++ program online
#include<iostream>
#include<vector>
#include<algorithm>
using namespace std;

int raft(int n, int k, std::vector<int> arr)
{
	sort(arr.begin(), arr.end());
	vector<int> arr1;
	for (int i = n - 1; i >= 0; i--)
	{
		arr1.push_back(arr[i]);
	}
	for (int i = 0; i < n; i++)
	{
		cout << arr1[i] << endl;
	}
	int sumGoats = 0;
	for (int i = 0; i < n; i++)
	{
		sumGoats += arr1[i];
	}
	cout << sumGoats << endl;
	double minCapacity = ceil(sumGoats / k);
	cout << "mc" << minCapacity;
	vector<bool> visited;
	for (int i = 0; i < n; i++)
	{
		visited.push_back(false);
	}
	int capacityPerCourse = 0;
	for (int j = 0; j < k - 1; j++)
	{
		int minCapacity1 = minCapacity;
		for (int i = 0; i < arr.size(); i++)
		{
			if (minCapacity1 - arr1[i] >= 0 && visited[i] == false)
			{
				minCapacity1 -= arr1[i];
				visited[i] = true;
				cout << "capacity";
				cout << minCapacity1 << endl;
			}

		}
		capacityPerCourse += (minCapacity - minCapacity1);
		minCapacity += minCapacity1;
		cout << minCapacity << endl;

	}
	cout << capacityPerCourse << "cp" << endl;
	return sumGoats - capacityPerCourse;
}



int main()
{
	int n;
	cin >> n;
	int k;
	cin >> k;
	std::vector<int> arr;
	int goat;
	for (int i = 0; i < n; i++)
	{
		cin >> goat;
		arr.push_back(goat);
	}
	cout << raft(n, k, arr) << " " << endl;

}