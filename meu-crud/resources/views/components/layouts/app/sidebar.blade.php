<aside :class="{ 'w-full md:w-64': sidebarOpen, 'w-0 md:w-16 hidden md:block': !sidebarOpen }"
    class="bg-pink-100 text-pink-900 border-r border-pink-300 dark:border-pink-400 sidebar-transition overflow-hidden shadow-lg">
    
    <!-- Sidebar Content -->
    <div class="h-full flex flex-col">
        <!-- Sidebar Menu -->
        <nav class="flex-1 overflow-y-auto custom-scrollbar py-4">
            <ul class="space-y-1 px-2">
               
              <x-layouts.sidebar-link href="{{ route('dashboard') }}" icon='fas-house'
                                :active="request()->routeIs('dashboard*')">Dashboard</x-layouts.sidebar-link>

                            <!-- Produtos -->
                            <x-layouts.sidebar-link 
                                href="{{ route('produtos.index') }}" 
                                icon='fas-box' 
                                :active="request()->routeIs('produtos*')">
                                Produtos
                            </x-layouts.sidebar-link>



                <!-- Outros links podem seguir o mesmo padrão -->
            </ul>
        </nav>
    </div>
</aside>
