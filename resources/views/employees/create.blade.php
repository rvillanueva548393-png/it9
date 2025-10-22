<x-app-layout>
    <div class="flex flex-col h-full">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Register</h2>
        </div>

        <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col flex-grow">
            @csrf
            <div class="flex-grow">
                <div class="grid grid-cols-1 mb-8 md:grid-cols-2 gap-x-8 gap-y-4">
                    <div>
                        <label for="first_name" class="block mb-1 text-sm font-medium text-gray-700">FIRST NAME</label>
                        <input type="text" name="first_name" id="first_name" placeholder="Enter first name..." class="w-full bg-gray-100 border-gray-300 rounded-md shadow-sm" value="{{ old('first_name') }}" required>
                    </div>
                    <div>
                        <label for="middle_name" class="block mb-1 text-sm font-medium text-gray-700">MIDDLE NAME</label>
                        <input type="text" name="middle_name" id="middle_name" placeholder="Enter middle name..." class="w-full bg-gray-100 border-gray-300 rounded-md shadow-sm" value="{{ old('middle_name') }}">
                    </div>
                    <div>
                        <label for="last_name" class="block mb-1 text-sm font-medium text-gray-700">LAST NAME</label>
                        <input type="text" name="last_name" id="last_name" placeholder="Enter last name..." class="w-full bg-gray-100 border-gray-300 rounded-md shadow-sm" value="{{ old('last_name') }}" required>
                    </div>
                    <div>
                        <label for="contact_number" class="block mb-1 text-sm font-medium text-gray-700">CONTACT NUMBER</label>
                        <input type="text" name="contact_number" id="contact_number" placeholder="Enter contact number..." class="w-full bg-gray-100 border-gray-300 rounded-md shadow-sm" value="{{ old('contact_number') }}">
                    </div>
                    <div>
                        <label for="department" class="block mb-1 text-sm font-medium text-gray-700">DEPARTMENT</label>
                        <input type="text" name="department" id="department" placeholder="e.g., Sales, Admin..." class="w-full bg-gray-100 border-gray-300 rounded-md shadow-sm" value="{{ old('department') }}" required>
                    </div>
                    <div>
                        <label for="position" class="block mb-1 text-sm font-medium text-gray-700">POSITION</label>
                        <input type="text" name="position" id="position" placeholder="e.g., Sales Agent..." class="w-full bg-gray-100 border-gray-300 rounded-md shadow-sm" value="{{ old('position') }}" required>
                    </div>
                     <div class="md:col-span-2">
                        <label for="address" class="block mb-1 text-sm font-medium text-gray-700">COMPLETE ADDRESS</label>
                        <input name="address" id="address" placeholder="Enter complete address..." class="w-full bg-gray-100 border-gray-300 rounded-md shadow-sm" value="{{ old('address') }}"/>
                    </div>
                </div>

                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700">FACE PICTURE</label>
                    <div class="flex justify-center max-w-sm px-6 pt-5 pb-6 mt-1 border-2 border-gray-300 border-dashed rounded-md bg-gray-50">
                        <div class="space-y-1 text-center">
                            <svg class="w-12 h-12 mx-auto text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true"><path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            <div class="flex text-sm text-gray-600"><label for="face_picture" class="relative font-medium text-blue-600 rounded-md cursor-pointer bg-gray-50 hover:text-blue-500"><span>Upload a file</span><input id="face_picture" name="face_picture" type="file" class="sr-only"></label></div>
                            <p class="text-xs text-gray-500">PNG, JPG up to 2MB</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end mt-8">
                <button type="submit" class="px-8 py-2 font-semibold text-gray-800 bg-yellow-400 rounded-md hover:bg-yellow-500">DONE</button>
            </div>
        </form>
    </div>
</x-app-layout>