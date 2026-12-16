<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            User Management Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Dashboard Heading -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Registered Users
                </h1>

                <p class="text-gray-500 mt-1">
                    Manage all registered users from here.
                </p>
            </div>

            <!-- Total Users -->
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-gray-500 text-sm font-medium">
                    Total Registered Users
                </h3>

                <p class="text-3xl font-bold text-indigo-600 mt-2">
                  {{ $users->count() }}
                </p>
            </div>

            <!-- Users Table -->
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    ID
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Name
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Email
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Registered At
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">

                            @forelse ($users as $user)

                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $user->id }}
                                </td>

                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ $user->name }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $user->email }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $user->created_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-sm text-right whitespace-nowrap">
                                    <a href="{{ route('users.edit', $user) }}"
                                        class="inline-flex items-center px-3 py-1.5 bg-green-600 
                                          text-xs font-medium rounded-md hover:bg-indigo-700">
                                        Edit
                                    </a>

                                    <form action="{{ route('users.destroy', $user) }}"
                                        method="POST"
                                        class="inline-block ml-2"
                                        onsubmit="return confirm('Are you sure you want to delete this user?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-3 py-1.5 bg-red-600 text-white text-xs font-medium rounded-md hover:bg-red-700">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            @empty

                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                    No registered users found.
                                </td>
                            </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

               

            </div>

        </div>
    </div>

</x-app-layout>