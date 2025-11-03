<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secret Santa Assignment - {{ $currentYear }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-red-50 to-green-50 min-h-screen">
    @include('components.progress-nav')
    
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-green-800 mb-2">
                <i class="fas fa-gifts mr-3"></i>Secret Santa {{ $currentYear }}
            </h1>
            <p class="text-gray-600">Assign Secret Santa partners for the holiday season!</p>
        </div>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6" role="alert">
                <div class="flex">
                    <div class="py-1"><i class="fas fa-check-circle mr-2"></i></div>
                    <div>{{ session('success') }}</div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6" role="alert">
                <div class="flex">
                    <div class="py-1"><i class="fas fa-exclamation-circle mr-2"></i></div>
                    <div>{{ session('error') }}</div>
                </div>
            </div>
        @endif

        <!-- Setup Status -->
        <div class="max-w-4xl mx-auto mb-8">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        @if($setupComplete)
                            <i class="fas fa-check-circle text-green-600 text-2xl mr-3"></i>
                            <div>
                                <h2 class="text-xl font-semibold text-gray-800">Setup Complete!</h2>
                                <p class="text-gray-600">All RSVPs collected and wishlists uploaded. Ready for assignments.</p>
                            </div>
                        @else
                            <i class="fas fa-exclamation-triangle text-yellow-600 text-2xl mr-3"></i>
                            <div>
                                <h2 class="text-xl font-semibold text-gray-800">Setup In Progress</h2>
                                <p class="text-gray-600">
                                    @if(!$everyoneHasRsvp)
                                        Some people haven't RSVP'd yet.
                                    @elseif(!$allRsvpPeopleHaveWishlists)
                                        {{ $peopleWithoutWishlists->count() }} people still need to upload wishlists.
                                    @endif
                                    Complete setup to enable assignments.
                                </p>
                            </div>
                        @endif
                    </div>
                    <a href="{{ route('setup') }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200 inline-flex items-center">
                        <i class="fas fa-cogs mr-2"></i>{{ $setupComplete ? 'Manage Setup' : 'Continue Setup' }}
                    </a>
                </div>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-8">
            <!-- Assignment Form -->
            <div class="bg-white rounded-lg shadow-lg p-6 {{ !$setupComplete ? 'opacity-50' : '' }}">
                <h2 class="text-2xl font-semibold text-gray-800 mb-4">
                    <i class="fas fa-user-plus mr-2 text-green-600"></i>Make Assignment
                    @if(!$setupComplete)
                        <span class="text-sm text-gray-500 font-normal">(Setup Required)</span>
                    @endif
                </h2>
                
                @if($setupComplete && $availablePeople->count() > 0)
                    <form action="{{ route('secret-santa.assign') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="giver_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Select Person to Assign Secret Santa:
                            </label>
                            <select name="giver_id" id="giver_id" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500" 
                                    required>
                                <option value="">Choose a person...</option>
                                @foreach($availablePeople as $person)
                                    <option value="{{ $person->id }}">{{ $person->name }} ({{ $person->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded-md">
                            <p class="text-sm text-blue-700">
                                <i class="fas fa-envelope mr-2"></i>
                                <strong>Email Notification:</strong> The selected person will receive an email with their Secret Santa assignment details.
                            </p>
                        </div>
                        
                        <button type="submit" 
                                class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-md transition duration-200 flex items-center justify-center">
                            <i class="fas fa-magic mr-2"></i>Assign Secret Santa & Send Email
                        </button>
                    </form>
                @elseif(!$allRsvpPeopleHaveWishlists)
                    <div class="text-center py-8">
                        <i class="fas fa-clock text-4xl text-gray-400 mb-4"></i>
                        <p class="text-gray-600">Assignments disabled until all wishlists are uploaded.</p>
                        <p class="text-sm text-gray-500 mt-2">Please ensure all RSVP'd people have their wishlists imported above.</p>
                    </div>
                @elseif(!$setupComplete)
                    <div class="text-center py-8">
                        <i class="fas fa-cogs text-4xl text-gray-400 mb-4"></i>
                        <p class="text-gray-600">Setup must be completed first.</p>
                        <p class="text-sm text-gray-500 mt-2">Complete RSVPs and wishlist uploads before making assignments.</p>
                        <div class="mt-4">
                            <a href="{{ route('setup') }}" 
                               class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200 inline-flex items-center">
                                <i class="fas fa-arrow-right mr-2"></i>Continue Setup
                            </a>
                        </div>
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-users-slash text-4xl text-gray-400 mb-4"></i>
                        <p class="text-gray-600">No people available for assignment.</p>
                        <p class="text-sm text-gray-500 mt-2">All participants have been assigned or there are no people in the system.</p>
                    </div>
                @endif
            </div>

            <!-- Statistics -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">
                    <i class="fas fa-chart-bar mr-2 text-purple-600"></i>Statistics
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
                    <div class="bg-blue-50 rounded-lg p-4">
                        <div class="text-2xl font-bold text-blue-600">{{ $availablePeople->count() }}</div>
                        <div class="text-sm text-gray-600">Available for Assignment</div>
                    </div>
                    <div class="bg-green-50 rounded-lg p-4">
                        <div class="text-2xl font-bold text-green-600">{{ $assignments->count() }}</div>
                        <div class="text-sm text-gray-600">Assignments Made</div>
                    </div>
                    <div class="bg-purple-50 rounded-lg p-4">
                        <div class="text-2xl font-bold text-purple-600">{{ $currentYear }}</div>
                        <div class="text-sm text-gray-600">Current Year</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Current Assignments (Collapsible) -->
        <div class="mt-8 bg-white rounded-lg shadow-lg p-6">
            <div class="flex justify-between items-center mb-4">
                <button onclick="toggleAssignments()" class="flex items-center text-2xl font-semibold text-gray-800 hover:text-gray-600 transition duration-200">
                    <i class="fas fa-list mr-2 text-red-600"></i>Current Assignments
                    <i id="toggle-icon" class="fas fa-chevron-down ml-2 text-gray-500 transition-transform duration-200"></i>
                </button>
                @if($assignments->count() > 0)
                    <form action="{{ route('secret-santa.reset') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" 
                                onclick="return confirm('Are you sure you want to reset all assignments for this year?')"
                                class="bg-red-600 hover:bg-red-700 text-white text-sm font-bold py-1 px-3 rounded transition duration-200">
                            <i class="fas fa-redo mr-1"></i>Reset All
                        </button>
                    </form>
                @endif
            </div>
            
            <div id="assignments-content" class="hidden">
                @if($assignments->count() > 0)
                    <div class="space-y-3">
                        @foreach($assignments as $assignment)
                            <div class="bg-gray-50 rounded-lg p-4 border-l-4 border-green-500">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-800">
                                            <i class="fas fa-user text-blue-600 mr-2"></i>{{ $assignment->giver->name }}
                                        </p>
                                        <p class="text-sm text-gray-600">
                                            <i class="fas fa-arrow-right text-green-600 mr-2"></i>Secret Santa: <span class="font-medium">{{ $assignment->receiver->name }}</span>
                                        </p>
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        <i class="fas fa-clock mr-1"></i>{{ $assignment->assigned_at->format('M j, g:i A') }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-clipboard-list text-4xl text-gray-400 mb-4"></i>
                        <p class="text-gray-600">No assignments made yet.</p>
                        <p class="text-sm text-gray-500 mt-2">Start by selecting someone from the dropdown above!</p>
                    </div>
                @endif
            </div>
        </div>


    </div>

    <script>
        function toggleAssignments() {
            const content = document.getElementById('assignments-content');
            const icon = document.getElementById('toggle-icon');
            
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
                icon.style.transform = 'rotate(180deg)';
            } else {
                content.classList.add('hidden');
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
                icon.style.transform = 'rotate(0deg)';
            }
        }
        
        function toggleRsvp() {
            const content = document.getElementById('rsvp-content');
            const icon = document.getElementById('rsvp-toggle-icon');
            
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
                icon.style.transform = 'rotate(180deg)';
            } else {
                content.classList.add('hidden');
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
                icon.style.transform = 'rotate(0deg)';
            }
        }
        
        function toggleImport() {
            const content = document.getElementById('import-content');
            const icon = document.getElementById('import-toggle-icon');
            
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
                icon.style.transform = 'rotate(180deg)';
            } else {
                content.classList.add('hidden');
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
                icon.style.transform = 'rotate(0deg)';
            }
        }
        
        function downloadSampleCSV() {
            const csvContent = `Item Name,Description,URL
Wireless Headphones,Noise-cancelling Bluetooth headphones,https://example.com/headphones
Coffee Maker,Programmable drip coffee maker,https://example.com/coffee-maker
Book: "The Midnight Library",Bestselling novel by Matt Haig,https://example.com/book
Yoga Mat,Non-slip exercise mat,https://example.com/yoga-mat
Smart Watch,Fitness tracking smartwatch,https://example.com/watch`;
            
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', 'wishlist_sample.csv');
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // Auto-hide flash messages after 10 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const flashMessages = document.querySelectorAll('[role="alert"]');
            
            flashMessages.forEach(function(message) {
                setTimeout(function() {
                    message.style.transition = 'opacity 0.5s ease-out';
                    message.style.opacity = '0';
                    
                    setTimeout(function() {
                        message.style.display = 'none';
                    }, 500); // Wait for fade out animation to complete
                }, 10000); // 10 seconds
            });
        });
    </script>
</body>
</html>
