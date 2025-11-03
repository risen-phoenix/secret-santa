@php
    $currentRoute = request()->route()->getName();
    $steps = [
        'landing' => ['name' => 'Import', 'icon' => 'fas fa-upload', 'route' => 'landing'],
        'setup' => ['name' => 'Setup', 'icon' => 'fas fa-cogs', 'route' => 'setup'],
        'secret-santa.index' => ['name' => 'Assignments', 'icon' => 'fas fa-gifts', 'route' => 'secret-santa.index']
    ];
    
    $stepOrder = ['landing', 'setup', 'secret-santa.index'];
    $currentIndex = array_search($currentRoute, $stepOrder);
@endphp

<div class="bg-white shadow-sm border-b mb-8">
    <div class="container mx-auto px-4 py-4">
        <div class="flex items-center justify-between">
            <!-- Logo/Title -->
            <div class="flex items-center">
                <i class="fas fa-gifts text-2xl text-green-600 mr-3"></i>
                <h1 class="text-xl font-bold text-gray-800">Secret Santa {{ date('Y') }}</h1>
            </div>
            
            <!-- Progress Steps -->
            <div class="flex items-center space-x-8">
                @foreach($stepOrder as $index => $step)
                    @php
                        $stepData = $steps[$step];
                        $isActive = $currentRoute === $step;
                        $isCompleted = $index < $currentIndex;
                        $isAccessible = $index <= $currentIndex;
                    @endphp
                    
                    <div class="flex items-center">
                        @if($index > 0)
                            <div class="w-8 h-px {{ $isCompleted ? 'bg-green-500' : 'bg-gray-300' }} mr-4"></div>
                        @endif
                        
                        <a href="{{ $isAccessible ? route($stepData['route']) : '#' }}" 
                           class="flex items-center px-3 py-2 rounded-lg transition duration-200 {{ $isAccessible ? 'hover:bg-gray-100' : 'cursor-not-allowed opacity-50' }}">
                            <div class="flex items-center justify-center w-8 h-8 rounded-full mr-2 {{ $isActive ? 'bg-blue-600 text-white' : ($isCompleted ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-600') }}">
                                @if($isCompleted)
                                    <i class="fas fa-check text-sm"></i>
                                @else
                                    <i class="{{ $stepData['icon'] }} text-sm"></i>
                                @endif
                            </div>
                            <span class="text-sm font-medium {{ $isActive ? 'text-blue-600' : ($isCompleted ? 'text-green-600' : 'text-gray-600') }}">
                                {{ $stepData['name'] }}
                            </span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
