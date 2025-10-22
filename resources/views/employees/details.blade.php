<x-app-layout>
    <div class="flex flex-col h-full">
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="text-sm text-gray-500">Employee > Employee Details</p>
                <h2 class="text-2xl font-bold text-gray-800">Employee Details</h2>
            </div>
            </div>

        <div class="flex-grow space-y-6">

            <div class="p-6 border-t-4 border-yellow-400 rounded-lg shadow-md bg-gray-50">
                <div class="flex flex-col items-center gap-6 md:flex-row">
                    <img class="object-cover w-24 h-24 rounded-full ring-4 ring-yellow-200" src="{{ $employee->face_picture ? asset('storage/' . $employee->face_picture) : 'https://via.placeholder.com/150' }}" alt="Profile photo">

                    <div class="grid flex-1 grid-cols-2 gap-4 text-center md:grid-cols-4 md:text-left">
                        <div>
                            <p class="text-sm text-gray-500">Phone Number</p>
                            <p class="font-semibold text-gray-800">{{ $employee->contact_number ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Address</p>
                            <p class="font-semibold text-gray-800">{{ $employee->address ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Age</p>
                            <p class="font-semibold text-gray-800">--</p> </div>
                         <div>
                            <p class="text-sm text-gray-500">Status Today</p>
                            @if($statusToday == 'Present')
                                <span class="inline-flex px-2 text-xs font-semibold leading-5 text-green-800 bg-green-100 rounded-full">Present</span>
                            @elseif($statusToday == 'Late')
                                <span class="inline-flex px-2 text-xs font-semibold leading-5 text-red-800 bg-red-100 rounded-full">Late</span>
                            @else
                                <span class="inline-flex px-2 text-xs font-semibold leading-5 text-gray-800 bg-gray-200 rounded-full">Absent</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex space-x-2">
                        <form action="{{ route('attendance.check-in', $employee) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 text-white bg-green-500 rounded-md hover:bg-green-600">Check In</button>
                        </form>
                         <form action="{{ route('attendance.check-out', $employee) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 text-white bg-red-500 rounded-md hover:bg-red-600">Check Out</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                 <div class="flex items-center gap-4 p-6 rounded-lg shadow-md bg-gray-50">
                    <div class="p-3 text-yellow-600 bg-yellow-100 rounded-full">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-gray-800">{{ $totalPresent }}</p>
                        <p class="text-sm text-gray-500">Total Attendance</p>
                    </div>
                </div>
                 <div class="flex items-center gap-4 p-6 rounded-lg shadow-md bg-gray-50">
                     <div class="p-3 text-yellow-600 bg-yellow-100 rounded-full">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-gray-800">{{ $totalHoursFormatted }}</p>
                        <p class="text-sm text-gray-500">Total Hours</p>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="mb-4 text-xl font-bold text-gray-800">Attendance History</h3>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @forelse($attendances as $attendance)
                        <div class="bg-white p-4 rounded-lg shadow-md border-l-4
                            @if($attendance->status == 'Present') border-green-500
                            @elseif($attendance->status == 'Late') border-red-500
                            @else border-gray-400 @endif">
                            <div class="flex items-center justify-between mb-2">
                                <p class="text-sm font-semibold">{{ \Carbon\Carbon::parse($attendance->date)->format('D, M d, Y') }}</p>
                                @if($attendance->status == 'Present')
                                    <span class="px-2 text-xs font-semibold text-green-800 bg-green-100 rounded-full">Present</span>
                                @elseif($attendance->status == 'Late')
                                    <span class="px-2 text-xs font-semibold text-red-800 bg-red-100 rounded-full">Late</span>
                                @else
                                    <span class="px-2 text-xs font-semibold text-gray-800 bg-gray-100 rounded-full">Absent</span>
                                @endif
                            </div>
                            <div class="text-sm text-gray-600">
                                <p>Check In: <span class="font-medium">{{ $attendance->check_in_time ? \Carbon\Carbon::parse($attendance->check_in_time)->format('h:i A') : '--' }}</span></p>
                                <p>Check Out: <span class="font-medium">{{ $attendance->check_out_time ? \Carbon\Carbon::parse($attendance->check_out_time)->format('h:i A') : '--' }}</span></p>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 md:col-span-3">No attendance records found for this employee.</p>
                    @endforelse
                </div>
                <div class="mt-4">
                    {{ $attendances->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>