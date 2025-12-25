<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                <div class="mb-4">
                    <x-status-badge :status="$isWorking ? 'active' : 'offline'" />
                </div>

                <h3 class="text-2xl font-bold mb-6">
                    {{ $isWorking ? 'You are currently clocked in.' : 'Ready to work?' }}
                </h3>

                @if(session('status'))
                    <div class="mb-4 text-green-600 font-bold">{{ session('status') }}</div>
                @endif
                @if(session('error'))
                    <div class="mb-4 text-red-600 font-bold">{{ session('error') }}</div>
                @endif

                @if($isWorking)
                    <form action="{{ route('attendance.check-out') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="max-w-xs mx-auto">
                            <button type="submit" style="background-color: #dc2626; color: white; width: 100%; padding: 12px; border-radius: 8px; font-weight: bold; cursor: pointer; border: none;">
                                Check Out
                            </button>
                        </div>
                    </form>
                @else
                    <form action="{{ route('attendance.check-in') }}" method="POST">
                        @csrf
                        <div class="max-w-xs mx-auto">
                            <button type="submit" style="background-color: #2563eb; color: white; width: 100%; padding: 12px; border-radius: 8px; font-weight: bold; cursor: pointer; border: none;">
                                Check In
                            </button>
                        </div>
                    </form>
                @endif
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4 text-gray-700">Recent Attendance</h3>
                <x-attendance-table :history="$history" />
            </div>

        </div>
    </div>
</x-app-layout>
