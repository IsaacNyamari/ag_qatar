{{-- resources/views/livewire/layout/sidebar.blade.php --}}
<div class="h-full flex flex-col bg-white">
    <!-- Sidebar Header -->
    <div class="p-4 border-b border-gray-200 {{ $collapsed ? 'px-3' : '' }}">
        @if(!$collapsed)
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
                <div class="h-8 w-8 rounded-lg bg-blue-600 flex items-center justify-center">
                    <i class="fas fa-church text-white"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-gray-800">{{ config('app.name', 'Church') }}</h1>
                    <p class="text-xs text-gray-500">Welcome to our church</p>
                </div>
            </a>
        @else
            <a href="{{ route('dashboard') }}" class="flex justify-center">
                <div class="h-8 w-8 rounded-lg bg-blue-600 flex items-center justify-center">
                    <i class="fas fa-church text-white"></i>
                </div>
            </a>
        @endif
    </div>

    <!-- Navigation Items -->
    <div class="flex-1 overflow-y-auto sidebar-scrollbar py-4">
        <nav class="space-y-1 {{ $collapsed ? 'px-2' : 'px-3' }}">
            <!-- Main Navigation -->
            @foreach($navigationItems as $index => $item)
                @if(isset($item['submenu']))
                    <div class="mb-1">
                        @if($collapsed)
                            <!-- Collapsed: Just icon with tooltip -->
                            <div class="relative group">
                                <a href="#"
                                   wire:click.prevent="toggleSubmenu({{ $index }})"
                                   class="flex items-center justify-center p-3 rounded-lg hover:bg-gray-100 text-gray-700 hover:text-gray-900 transition-colors duration-200 {{ $item['active'] ? 'bg-blue-50 text-blue-600' : '' }}">
                                    <i class="{{ $item['icon'] }} text-lg"></i>
                                </a>
                                <!-- Tooltip for collapsed state -->
                                <div class="absolute left-full ml-2 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity z-50 whitespace-nowrap">
                                    {{ $item['title'] }}
                                    @if(isset($openSubmenus[$index]))
                                        <div class="mt-1">
                                            @foreach($item['submenu'] as $subItem)
                                                <div class="py-1">{{ $subItem['title'] }}</div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <!-- Expanded: Full menu with submenu -->
                            <button wire:click="toggleSubmenu({{ $index }})"
                                    class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-gray-100 text-gray-700 hover:text-gray-900 transition-colors duration-200 {{ $item['active'] ? 'bg-blue-50 text-blue-600' : '' }}">
                                <div class="flex items-center space-x-3">
                                    <i class="{{ $item['icon'] }} text-lg"></i>
                                    <span class="font-medium">{{ $item['title'] }}</span>
                                </div>
                                <i class="fas fa-chevron-down text-xs transition-transform duration-200 {{ isset($openSubmenus[$index]) ? 'transform rotate-180' : '' }}"></i>
                            </button>
                            
                            <!-- Submenu items -->
                            @if(isset($openSubmenus[$index]))
                                <div class="ml-10 mt-1 space-y-1">
                                    @foreach($item['submenu'] as $subItem)
                                        <a href="{{ route($subItem['route']) }}"
                                           wire:navigate
                                           class="block px-3 py-2 text-sm rounded-lg hover:bg-gray-100 text-gray-600 hover:text-gray-900 transition-colors duration-200">
                                            {{ $subItem['title'] }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        @endif
                    </div>
                @else
                    <a href="{{ route($item['route']) }}"
                       wire:navigate
                       class="flex items-center {{ $collapsed ? 'justify-center' : '' }} p-3 rounded-lg hover:bg-gray-100 text-gray-700 hover:text-gray-900 transition-colors duration-200 {{ $item['active'] ? 'bg-blue-50 text-blue-600' : '' }}">
                        <i class="{{ $item['icon'] }} text-lg {{ !$collapsed ? 'mr-3' : '' }}"></i>
                        @if(!$collapsed)
                            <span class="font-medium">{{ $item['title'] }}</span>
                        @else
                            <!-- Tooltip for collapsed links -->
                            <div class="absolute left-full ml-2 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 hover:opacity-100 transition-opacity z-50 whitespace-nowrap">
                                {{ $item['title'] }}
                            </div>
                        @endif
                    </a>
                @endif
            @endforeach

            <!-- Admin Section Divider -->
            @if($isAdmin && !$collapsed)
                <div class="pt-4 mt-4 border-t border-gray-200">
                    <p class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Administration</p>
                </div>
            @endif

            <!-- Admin Navigation -->
            @if($isAdmin)
                @foreach($adminNavigationItems as $item)
                    <a href="{{ route($item['route']) }}"
                       wire:navigate
                       class="flex items-center {{ $collapsed ? 'justify-center' : '' }} p-3 rounded-lg hover:bg-gray-100 text-gray-700 hover:text-gray-900 transition-colors duration-200 {{ $item['active'] ? 'bg-blue-50 text-blue-600' : '' }}">
                        <i class="{{ $item['icon'] }} text-lg {{ !$collapsed ? 'mr-3' : '' }}"></i>
                        @if(!$collapsed)
                            <span class="font-medium">{{ $item['title'] }}</span>
                        @endif
                    </a>
                @endforeach
            @endif
        </nav>
    </div>

    <!-- Sidebar Footer -->
    <div class="p-4 border-t border-gray-200 {{ $collapsed ? 'px-3' : '' }}">
        @if(!$collapsed)
            <div class="flex items-center space-x-3">
                <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-semibold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                </div>
            </div>
        @else
            <div class="flex justify-center">
                <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-semibold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        @endif
    </div>
</div>