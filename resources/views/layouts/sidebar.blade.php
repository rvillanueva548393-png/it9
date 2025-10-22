<div x-data="{ employeeOpen: {{ request()->routeIs('employees.*') ? 'true' : 'false' }} }" class="flex flex-col text-gray-700 shadow-lg w-72 bg-gray-50">

    <div class="flex flex-col items-center justify-center h-40 bg-yellow-400">
        <div class="w-16 h-16 mb-2 bg-gray-200 rounded-full"></div> <h1 class="text-xl font-bold text-gray-800">ADMIN DASHBOARD</h1>
    </div>

    <nav class="flex-grow px-4 py-6 space-y-2">
        <p class="px-4 text-xs font-semibold text-gray-500 uppercase">Main Menu</p>

        <div class="relative">
            <button @click="employeeOpen = !employeeOpen" class="w-full flex items-center justify-between px-4 py-2.5 rounded-lg transition-colors duration-200 {{ request()->routeIs('employees.*') ? 'bg-yellow-100 text-yellow-800' : 'hover:bg-gray-200' }}">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M15 21a6 6 0 00-9-5.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-3-5.197m0 0A5.995 5.995 0 006 7.5a5.995 5.995 0 00-3 5.197M12 12.75a5.995 5.995 0 003 5.197m0 0A5.995 5.995 0 0018 7.5a5.995 5.995 0 003-5.197m0 0A5.995 5.995 0 0012 4.354m0 0A5.995 5.995 0 006 7.5a5.995 5.995 0 00-3 5.197"></path></svg>
                    <span>Employee</span>
                </div>
                <svg :class="{'rotate-180': employeeOpen}" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            <div x-show="employeeOpen" x-transition class="pl-12 mt-1 space-y-1">
                <a href="{{ route('employees.index') }}" class="block px-4 py-2 text-sm rounded-md {{ request()->routeIs('employees.index') ? 'text-yellow-600 font-bold' : 'hover:text-yellow-600' }}">Full Employee List</a>
                <a href="{{ route('employees.create') }}" class="block px-4 py-2 text-sm rounded-md {{ request()->routeIs('employees.create') ? 'text-yellow-600 font-bold' : 'hover:text-yellow-600' }}">Register</a>
            </div>
        </div>

        <a href="{{ route('attendance.logs') }}" class="flex items-center px-4 py-2.5 rounded-lg transition-colors duration-200 {{ request()->routeIs('attendance.logs') ? 'bg-yellow-100 text-yellow-800' : 'hover:bg-gray-200' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
    <span>Logs</span>
</a>
        <a href="#" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-200">Report</a>
        <a href="#" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-200">Activity Logs</a>
        <a href="#" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-200">Employee Attendance</a>

        <div class="pt-4">
            <p class="px-4 text-xs font-semibold text-gray-500 uppercase">Settings</p>
            <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-200">Settings</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a href="{{ route('logout') }}"
                    onclick="event.preventDefault(); this.closest('form').submit();"
                    class="flex items-center w-full px-4 py-2.5 rounded-lg hover:bg-gray-200">
                    Logout
                </a>
            </form>
        </div>
    </nav>
</div>