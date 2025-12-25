@props(['history'])

<div class="overflow-x-auto bg-white shadow rounded-lg mt-4">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-50">
            <tr>
                <th class="p-4 border-b text-sm font-medium text-gray-500">Date</th>
                <th class="p-4 border-b text-sm font-medium text-gray-500">Check In</th>
                <th class="p-4 border-b text-sm font-medium text-gray-500">Check Out</th>
            </tr>
        </thead>
        <tbody>
            @forelse($history as $record)
                <tr class="hover:bg-gray-50">
                    <td class="p-4 border-b text-gray-700">
                        {{ $record->check_in->toFormattedDateString() }}
                    </td>

                    <td class="p-4 border-b text-gray-700">
                        {{ $record->check_in->format('h:i A') }}
                    </td>

                    <td class="p-4 border-b text-gray-700">
                        {{ $record->check_out ? $record->check_out->format('h:i A') : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="p-6 text-center text-gray-500">
                        No records found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
