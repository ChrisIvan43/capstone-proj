<x-app-layout>

<div class="p-6">

    <h1 class="text-3xl font-bold mb-6">
        Activity Logs
    </h1>

    <table class="w-full border">

        <tr class="bg-gray-200">

            <th class="p-3">User</th>

            <th class="p-3">Action</th>

            <th class="p-3">Date</th>

        </tr>

        @foreach($logs as $log)

        <tr class="border-b">

            <td class="p-3">
                {{ $log->user }}
            </td>

            <td class="p-3">
                {{ $log->action }}
            </td>

            <td class="p-3">
                {{ $log->created_at }}
            </td>

        </tr>

        @endforeach

    </table>

</div>

</x-app-layout>