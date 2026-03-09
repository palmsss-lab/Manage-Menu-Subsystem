@extends('layouts.home')

@section('title', 'Menu Items')

@section('content')
<div class="relative min-h-screen bg-gradient-to-br from-[#fdf7f2] to-[#f5e8d9] overflow-hidden py-12 px-4 sm:px-6 lg:px-8">
    <!-- Decorative Background Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <!-- Large blurred circles -->
        <div class="absolute -top-20 -right-20 w-96 h-96 bg-[#ea5a47] opacity-5 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-20 -left-20 w-96 h-96 bg-[#c53030] opacity-5 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-gradient-to-r from-[#ea5a47]/5 to-[#c53030]/5 rounded-full blur-3xl"></div>
        
        <!-- Food-themed decorative icons -->
        <div class="absolute top-20 left-20 text-7xl opacity-10 transform rotate-12">🍽️</div>
        <div class="absolute bottom-20 right-20 text-7xl opacity-10 transform -rotate-12">🥘</div>
        <div class="absolute top-40 right-40 text-6xl opacity-10">🍲</div>
        <div class="absolute bottom-40 left-40 text-6xl opacity-10">🥗</div>
        <div class="absolute top-60 left-60 text-5xl opacity-10">🍜</div>
        <div class="absolute bottom-60 right-60 text-5xl opacity-10">🍛</div>
        
        <!-- Grid pattern overlay -->
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 1px 1px, #ea5a47 1px, transparent 0); background-size: 40px 40px; opacity: 0.02;"></div>
        
        <!-- Floating particles -->
        @for($i = 0; $i < 10; $i++)
            <div class="absolute w-2 h-2 bg-[#ea5a47] rounded-full opacity-10 animate-float" 
                 style="top: {{ rand(0, 100) }}%; left: {{ rand(0, 100) }}%; animation-delay: {{ rand(0, 5) }}s;"></div>
        @endfor
    </div>

    <div class="relative z-10 max-w-7xl mx-auto">
        <!-- Header with enhanced styling -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div class="flex items-center gap-3">
                <div class="relative">
                    <div class="absolute inset-0 bg-[#ea5a47] rounded-lg blur-md opacity-30"></div>
                    <div class="relative bg-gradient-to-br from-[#ea5a47] to-[#c53030] p-3 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                        </svg>
                    </div>
                </div>
                <h1 class="text-3xl font-black text-gray-800">
                    Menu <span class="text-[#ea5a47]">Items</span>
                </h1>
            </div>
            <a href="{{ route('menu-items.create') }}" 
               class="flex items-center gap-2 bg-gradient-to-r from-[#ea5a47] to-[#c53030] text-white font-bold px-6 py-3 rounded-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-[1.02] hover:from-[#c53030] hover:to-[#ea5a47]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Add New Menu Item</span>
            </a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center gap-2 animate-slideDown">
                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Search and Filter Card -->
        <div class="bg-white/95 backdrop-blur-sm rounded-3xl shadow-2xl p-6 border border-white/20 relative overflow-hidden mb-6">
            <div class="absolute top-0 left-0 w-32 h-32 bg-gradient-to-br from-[#ea5a47] to-[#c53030] opacity-5 rounded-br-3xl"></div>
            <form method="GET" action="{{ route('menu-items.index') }}" class="relative z-10">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="md:col-span-2">
                        <div class="relative group">
                            <span class="absolute left-3 top-3 text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" 
                                   name="search" 
                                   class="w-full pl-10 pr-4 py-3 bg-gray-50 border-2 border-gray-200 rounded-xl focus:border-[#ea5a47] focus:bg-white focus:ring-0 outline-none transition-all duration-300 group-hover:border-[#ea5a47]/50" 
                                   placeholder="Search by name..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>
                    <div>
                        <select name="category" 
                                class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-200 rounded-xl focus:border-[#ea5a47] focus:bg-white focus:ring-0 outline-none transition-all duration-300 hover:border-[#ea5a47]/50">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <button type="submit" 
                                class="w-full bg-gradient-to-r from-[#ea5a47] to-[#c53030] text-white font-bold py-3 px-4 rounded-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-[1.02] hover:from-[#c53030] hover:to-[#ea5a47]">
                            Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Menu Items Table Card -->
        <div class="bg-white/95 backdrop-blur-sm rounded-3xl shadow-2xl border border-white/20 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-bl from-[#ea5a47] to-[#c53030] opacity-5 rounded-bl-3xl"></div>
            
            <div class="relative z-10 overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-700">
                    <thead class="text-xs uppercase bg-gray-50/80 border-b-2 border-gray-200">
                        <tr>
                            <th scope="col" class="px-6 py-4">Image</th>
                            <th scope="col" class="px-6 py-4">Name</th>
                            <th scope="col" class="px-6 py-4">Category</th>
                            <th scope="col" class="px-6 py-4">Description</th>
                            <th scope="col" class="px-6 py-4">Price</th>
                            <th scope="col" class="px-6 py-4">Stock</th>
                            <th scope="col" class="px-6 py-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($menuItems as $item)
                        <tr class="hover:bg-gray-50/50 transition-colors duration-200">
                            <td class="px-6 py-4">
                                @if($item->image_path)
                                    @php
                                        // Check if it's an external URL (from seeder) or local path
                                        $isExternalUrl = filter_var($item->image_path, FILTER_VALIDATE_URL);
                                    @endphp
                                    
                                    @if($isExternalUrl)
                                        <!-- External URL from seeder -->
                                        <img src="{{ $item->image_path }}" 
                                             alt="{{ $item->name }}" 
                                             class="w-12 h-12 object-cover rounded-lg border-2 border-gray-200"
                                             loading="lazy"
                                             onerror="this.onerror=null; this.src='https://via.placeholder.com/50?text=Error';">
                                    @else
                                        <!-- Local uploaded image -->
                                        <img src="{{ Storage::url($item->image_path) }}" 
                                             alt="{{ $item->name }}" 
                                             class="w-12 h-12 object-cover rounded-lg border-2 border-gray-200"
                                             loading="lazy"
                                             onerror="this.onerror=null; this.src='https://via.placeholder.com/50?text=Error';">
                                    @endif
                                @else
                                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center border-2 border-gray-200">
                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $item->name }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 bg-[#ea5a47]/10 text-[#ea5a47] text-xs font-medium rounded-full">
                                    {{ $item->category->name }}
                                </span>
                            </td>
                            <td class="px-6 py-4 max-w-xs">
                                <p class="truncate text-gray-600">{{ Str::limit($item->description, 50) }}</p>
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900">
                                <span class="text-[#ea5a47] font-bold">{{ $item->formatted_price }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $status = $item->stock_status;
                                @endphp
                                <span class="px-3 py-1 text-xs font-medium rounded-full 
                                    @if($status['class'] === 'success') bg-green-100 text-green-700
                                    @elseif($status['class'] === 'warning') bg-yellow-100 text-yellow-700
                                    @elseif($status['class'] === 'danger') bg-red-100 text-red-700
                                    @else bg-gray-100 text-gray-700
                                    @endif">
                                    {{ $status['label'] }} ({{ $item->stock }})
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('menu-items.edit', $item) }}" 
                                       class="p-2 bg-yellow-100 text-yellow-600 rounded-lg hover:bg-yellow-200 transition-colors duration-200"
                                       title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <button type="button" 
                                            class="delete-item p-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition-colors duration-200"
                                            data-id="{{ $item->id }}"
                                            data-name="{{ $item->name }}"
                                            title="Delete">
                                        <svg class="w-5 h-5 cursor-pointer" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                    <form id="delete-form-{{ $item->id }}" 
                                          action="{{ route('menu-items.destroy', $item) }}" 
                                          method="POST" 
                                          class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                    </div>
                                    <h5 class="text-xl font-bold text-gray-600 mb-2">No Menu Items Found</h5>
                                    <p class="text-gray-500 mb-4">Get started by adding your first menu item.</p>
                                    <a href="{{ route('menu-items.create') }}" 
                                       class="flex items-center gap-2 bg-gradient-to-r from-[#ea5a47] to-[#c53030] text-white font-bold px-6 py-3 rounded-xl hover:shadow-2xl transition-all duration-300">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                        <span>Add Menu Item</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($menuItems->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                <div class="flex justify-center">
                    {{ $menuItems->withQueryString()->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay with blur effect -->
        <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" id="modal-overlay"></div>
        
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        
        <!-- Modal panel with enhanced styling -->
        <div class="relative inline-block align-bottom bg-white/95 backdrop-blur-sm rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-white/20">
            <!-- Decorative elements -->
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-bl from-[#ea5a47] to-[#c53030] opacity-5 rounded-bl-3xl"></div>
            <div class="absolute bottom-0 left-0 w-24 h-24 bg-gradient-to-tr from-[#ea5a47] to-[#c53030] opacity-5 rounded-tr-3xl"></div>
            
            <!-- Warning icon and content -->
            <div class="p-6 relative">
                <div class="sm:flex sm:items-start">
                    <!-- Warning icon with animation -->
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-14 w-14 rounded-full bg-red-50 sm:mx-0 sm:h-12 sm:w-12 animate-pulse">
                        <svg class="h-7 w-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    
                    <!-- Text content with enhanced typography -->
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                        <h3 class="text-xl font-black text-gray-900" id="modal-title">
                            Delete <span class="text-[#ea5a47]">Menu Item</span>
                        </h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-600 leading-relaxed" id="modal-message">
                                Are you sure you want to delete <span class="font-semibold text-[#ea5a47]" id="itemName"></span>? 
                                This action cannot be undone and all associated data will be permanently removed.
                            </p>
                        </div>
                        
                        <!-- Warning message -->
                        <div class="mt-3 bg-yellow-50 rounded-lg p-3 border-l-4 border-yellow-400">
                            <div class="flex items-start">
                                <svg class="w-4 h-4 text-yellow-600 mt-0.5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <p class="text-xs text-yellow-700">
                                    This action is irreversible. The menu item will be permanently deleted from your database.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Action buttons with enhanced styling -->
            <div class="px-6 py-4 bg-gray-50/80 border-t border-gray-200 flex flex-col sm:flex-row-reverse gap-3">
                <button type="button" id="confirmDelete" 
                        class="w-full inline-flex justify-center items-center gap-2 rounded-xl border border-transparent px-5 py-3 bg-gradient-to-r from-red-600 to-red-700 text-base font-bold text-white shadow-lg hover:shadow-xl transform hover:scale-[1.02] hover:from-red-700 hover:to-red-800 focus:outline-none transition-all duration-300 sm:ml-3 sm:w-auto sm:text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    <span>Yes, Delete Item</span>
                </button>
                
                <button type="button" id="cancelDelete" 
                        class="w-full inline-flex justify-center items-center gap-2 rounded-xl border-2 border-gray-200 px-5 py-3 bg-white text-base font-bold text-gray-700 shadow-sm hover:border-[#ea5a47] hover:bg-gray-50 hover:text-[#ea5a47] focus:outline-none transition-all duration-300 sm:mt-0 sm:w-auto sm:text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>Cancel</span>
                </button>
            </div>
        </div>
    </div>
</div>




<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get modal elements
    const modal = document.getElementById('deleteModal');
    const overlay = document.getElementById('modal-overlay');
    const itemNameSpan = document.getElementById('itemName');
    const confirmBtn = document.getElementById('confirmDelete');
    const cancelBtn = document.getElementById('cancelDelete');
    let currentDeleteForm = null;

    // Make sure modal is hidden on page load
    modal.classList.add('hidden');

    // Delete button click handlers
    document.querySelectorAll('.delete-item').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const itemId = this.dataset.id;
            const itemName = this.dataset.name;
            
            if (!itemId || !itemName) {
                alert('Error: Missing item information');
                return;
            }
            
            // Set the item name in modal (with quotes)
            itemNameSpan.textContent = `"${itemName}"`;
            
            // Get the delete form
            currentDeleteForm = document.getElementById(`delete-form-${itemId}`);
            
            if (!currentDeleteForm) {
                alert('Error: Delete form not found');
                return;
            }
            
            // Show modal
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Prevent scrolling
        });
    });

    // Confirm delete
    confirmBtn.addEventListener('click', function(e) {
        e.preventDefault();
        
        if (currentDeleteForm) {
            currentDeleteForm.submit();
        } else {
            alert('Error: No form to submit');
            hideModal();
        }
    });

    // Hide modal function
    function hideModal() {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
        currentDeleteForm = null;
    }

    // Cancel button
    cancelBtn.addEventListener('click', function(e) {
        e.preventDefault();
        hideModal();
    });

    // Click overlay to close
    overlay.addEventListener('click', function(e) {
        e.preventDefault();
        hideModal();
    });

    // Close with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            e.preventDefault();
            hideModal();
        }
    });

    // Auto-hide success alerts after 3 seconds
    setTimeout(function() {
        document.querySelectorAll('.bg-green-50').forEach(alert => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 3000);
});
</script>
<style>
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    .animate-float {
        animation: float 6s ease-in-out infinite;
    }
    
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
</style>
@endsection