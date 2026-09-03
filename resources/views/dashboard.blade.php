<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-gray-500 text-sm font-bold uppercase">Total Budget</h3>
                    <div class="mt-4">
                        <span class="text-3xl font-bold text-gray-900">₱125,615</span>
                        <p class="text-xs text-gray-500">remaining to pay</p>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5 mt-4">
                        <div class="bg-emerald-500 h-2.5 rounded-full" style="width: 30%"></div>
                    </div>
                    <div class="mt-4 flex justify-between text-sm">
                        <span class="text-emerald-600 font-bold">Paid: ₱50k</span>
                        <span class="text-gray-500">Total: ₱175k</span>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 relative">
                    <h3 class="text-gray-500 text-sm font-bold uppercase">Countdown</h3>
                    <div class="mt-4 text-center">
                        <span class="text-6xl font-bold text-gray-900">142</span>
                        <p class="text-gray-500">days to go</p>
                    </div>
                    <div class="mt-6 flex justify-center">
                        <span class="bg-gray-100 text-gray-600 text-xs font-bold px-3 py-1 rounded-full">
                            Oct 12, 2026
                        </span>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center">
                        <h3 class="text-gray-500 text-sm font-bold uppercase">Guest Tracker</h3>
                        <button class="text-gray-400 hover:text-gray-600">+</button>
                    </div>
                    <div class="mt-4">
                        <span class="text-5xl font-bold text-gray-900">32</span>
                        <span class="text-gray-500 text-sm">confirmed</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5 mt-4">
                        <div class="bg-emerald-500 h-2.5 rounded-full" style="width: 64%"></div>
                    </div>
                    <div class="mt-4 grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-500">Pending</p>
                            <p class="text-lg font-bold text-gray-900">15</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Declined</p>
                            <p class="text-lg font-bold text-red-500">3</p>
                        </div>
                    </div>
                </div>

            </div>
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-900">Upcoming Tasks</h3>
                    <a href="#" class="text-indigo-600 text-sm font-bold">View All</a>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                        <div class="flex items-center space-x-4">
                            <div
                                class="bg-yellow-100 text-yellow-700 w-10 h-10 rounded-full flex items-center justify-center font-bold text-xs">
                                05
                            </div>
                            <div>
                                <p class="text-gray-900 font-bold">Upload Reservation Fee</p>
                                <p class="text-xs text-gray-500">Required to lock 'Bronze Package'</p>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-yellow-600 bg-yellow-50 px-2 py-1 rounded">Due Today</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div
                                class="bg-gray-100 text-gray-600 w-10 h-10 rounded-full flex items-center justify-center font-bold text-xs">
                                12
                            </div>
                            <div>
                                <p class="text-gray-900 font-bold">Initial Food Tasting</p>
                                <p class="text-xs text-gray-500">Juan Carlo Catering</p>
                            </div>
                        </div>
                        <span class="text-xs text-gray-500">10:00 AM</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
