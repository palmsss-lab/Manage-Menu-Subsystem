@extends('layouts.home')

@section('title', 'Admin Dashboard')

@section('content')

        <main class="flex-1 overflow-y-auto">
            <!-- Top Bar -->
            <div class="bg-white/95 backdrop-blur-sm shadow-sm border-b border-gray-200 sticky top-0 z-10">
                <div class="px-8 py-4 flex justify-between items-center">
                    <h2 class="text-xl font-semibold text-gray-800">Dashboard Overview</h2>
                    <div class="flex items-center gap-4">
                        <span class="text-sm text-gray-500">{{ now()->format('l, F j, Y') }}</span>
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#ea5a47] to-[#c53030] flex items-center justify-center text-white font-bold text-sm shadow-md">
                            A
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="p-8">
                @if(session('success'))
                    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center gap-2 animate-slideDown">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

               
                  

                <!-- Main Dashboard Card -->
                <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                    <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">
                        <div class="w-1 h-8 bg-gradient-to-b from-[#ea5a47] to-[#c53030] rounded-full"></div>
                        <span>Welcome, <span class="text-[#ea5a47]">Admin</span></span>
                    </h2>
                    
                    <p class="text-gray-600 mb-8">Manage your restaurant efficiently from this dashboard. Use the sidebar to navigate through different sections.</p>
                    
                    <!-- Quick Action Grid -->
                  
                </div>
            </div>
        </main>
    </div>

<style>
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-slideDown {
        animation: slideDown 0.3s ease-out;
    }
    
    /* Custom scrollbar for sidebar */
    .overflow-y-auto::-webkit-scrollbar {
        width: 4px;
    }
    
    .overflow-y-auto::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    
    .overflow-y-auto::-webkit-scrollbar-thumb {
        background: #ea5a47;
        border-radius: 4px;
    }
    
    .overflow-y-auto::-webkit-scrollbar-thumb:hover {
        background: #c53030;
    }
</style>
@endsection