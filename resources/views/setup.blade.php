<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secret Santa Setup - {{ $currentYear }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-red-50 to-green-50 min-h-screen">
    @include('components.progress-nav')
    
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-green-800 mb-2">
                <i class="fas fa-cogs mr-3"></i>Secret Santa Setup {{ $currentYear }}
            </h1>
            <p class="text-gray-600">Configure RSVPs and collect wishlists before starting assignments!</p>
        </div>

        <!-- Progress Indicator -->
        <div class="max-w-4xl mx-auto mb-8">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">
                    <i class="fas fa-tasks mr-2 text-purple-600"></i>Setup Progress
                </h2>
                <div class="grid md:grid-cols-2 gap-6">
                    <!-- RSVP Progress -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-semibold text-blue-800">RSVP Collection</h3>
                            @if($everyoneHasRsvp)
                                <i class="fas fa-check-circle text-green-600 text-xl"></i>
                            @else
                                <i class="fas fa-clock text-yellow-600 text-xl"></i>
                            @endif
                        </div>
                        <div class="text-sm text-blue-700">
                            {{ $allPeople->whereNotNull('rsvp')->count() }} of {{ $allPeople->count() }} people responded
                        </div>
                        <div class="w-full bg-blue-200 rounded-full h-2 mt-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $allPeople->count() > 0 ? ($allPeople->whereNotNull('rsvp')->count() / $allPeople->count()) * 100 : 0 }}%"></div>
                        </div>
                    </div>

                    <!-- Wishlist Progress -->
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-semibold text-green-800">Wishlist Collection</h3>
                            @if($allRsvpPeopleHaveWishlists && $rsvpPeople->count() > 0)
                                <i class="fas fa-check-circle text-green-600 text-xl"></i>
                            @else
                                <i class="fas fa-clock text-yellow-600 text-xl"></i>
                            @endif
                        </div>
                        <div class="text-sm text-green-700">
                            {{ $rsvpPeople->filter(function($person) { return $person->wishlists->count() > 0; })->count() }} of {{ $rsvpPeople->count() }} RSVP'd people have wishlists
                        </div>
                        <div class="w-full bg-green-200 rounded-full h-2 mt-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: {{ $rsvpPeople->count() > 0 ? ($rsvpPeople->filter(function($person) { return $person->wishlists->count() > 0; })->count() / $rsvpPeople->count()) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                </div>

                @if($everyoneHasRsvp && $allRsvpPeopleHaveWishlists)
                    <div class="mt-6 text-center">
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            <i class="fas fa-check-circle mr-2"></i>
                            <strong>Setup Complete!</strong> All RSVPs collected and wishlists uploaded.
                        </div>
                        <a href="{{ route('secret-santa.index') }}" 
                           class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200 inline-flex items-center">
                            <i class="fas fa-arrow-right mr-2"></i>Proceed to Dashboard
                        </a>
                    </div>
                @endif
            </div>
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

        <!-- RSVP Management -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8 {{ $everyoneHasRsvp ? 'border-2 border-green-200' : '' }}">
            <div class="flex justify-between items-center mb-6">
                <button onclick="toggleRsvp()" class="flex items-center text-2xl font-semibold text-gray-800 hover:text-gray-600 transition duration-200">
                    <i class="fas fa-calendar-check mr-2 {{ $everyoneHasRsvp ? 'text-green-600' : 'text-indigo-600' }}"></i>RSVP Management
                    @if($everyoneHasRsvp)
                        <span class="text-sm text-green-600 font-normal ml-2">(Complete - Click to modify)</span>
                    @endif
                    <i id="rsvp-toggle-icon" class="fas fa-chevron-down ml-2 text-gray-500 transition-transform duration-200"></i>
                </button>
            </div>
            
            <div id="rsvp-content" class="{{ $everyoneHasRsvp ? 'hidden' : '' }}">
            
                <div class="mb-6 p-4 {{ $everyoneHasRsvp ? 'bg-green-50 border border-green-200' : 'bg-indigo-50 border border-indigo-200' }} rounded-md">
                    <p class="text-sm {{ $everyoneHasRsvp ? 'text-green-800' : 'text-indigo-800' }}">
                        <i class="fas fa-info-circle mr-2"></i>
                        @if($everyoneHasRsvp)
                            <strong>Complete!</strong> All people have responded. You can still modify RSVPs if needed.
                        @else
                            <strong>Note:</strong> Only people who have RSVP'd will be available for Secret Santa assignments and wishlist imports.
                        @endif
                    </p>
                </div>
                
                <div class="grid md:grid-cols-2 gap-6">
                    <!-- All People List -->
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">
                            <i class="fas fa-users mr-2 text-gray-600"></i>All People
                        </h3>
                        <div class="space-y-2">
                            @foreach($allPeople as $person)
                                <div class="flex items-center justify-between bg-white p-3 rounded border">
                                    <div class="flex items-center">
                                        @if($person->rsvp === true)
                                            <div class="w-3 h-3 rounded-full mr-3 bg-green-500"></div>
                                            <span class="font-medium text-green-800">{{ $person->name }}</span>
                                            <i class="fas fa-check-circle text-green-500 ml-2"></i>
                                            <span class="text-xs text-green-600 ml-2 font-semibold">YES</span>
                                        @elseif($person->rsvp === false)
                                            <div class="w-3 h-3 rounded-full mr-3 bg-red-500"></div>
                                            <span class="font-medium text-red-800">{{ $person->name }}</span>
                                            <i class="fas fa-times-circle text-red-500 ml-2"></i>
                                            <span class="text-xs text-red-600 ml-2 font-semibold">NO</span>
                                        @else
                                            <div class="w-3 h-3 rounded-full mr-3 bg-gray-300"></div>
                                            <span class="font-medium text-gray-600">{{ $person->name }}</span>
                                            <span class="text-xs text-gray-500 ml-2">No Response</span>
                                        @endif
                                    </div>
                                    <div class="flex gap-2">
                                        <form action="{{ route('rsvp.toggle') }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="person_id" value="{{ $person->id }}">
                                            <input type="hidden" name="rsvp_status" value="yes">
                                            <button type="submit" 
                                                    class="px-2 py-1 text-xs font-bold rounded transition duration-200 {{ $person->rsvp === true ? 'bg-green-200 text-green-800' : 'bg-green-100 hover:bg-green-200 text-green-700' }}">
                                                Yes
                                            </button>
                                        </form>
                                        <form action="{{ route('rsvp.toggle') }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="person_id" value="{{ $person->id }}">
                                            <input type="hidden" name="rsvp_status" value="no">
                                            <button type="submit" 
                                                    class="px-2 py-1 text-xs font-bold rounded transition duration-200 {{ $person->rsvp === false ? 'bg-red-200 text-red-800' : 'bg-red-100 hover:bg-red-200 text-red-700' }}">
                                                No
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- RSVP Summary -->
                    <div class="space-y-4">
                        <!-- YES RSVPs -->
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <h4 class="text-md font-semibold text-green-800 mb-3">
                                <i class="fas fa-check-circle mr-2"></i>YES Responses ({{ $rsvpPeople->count() }})
                            </h4>
                            <div class="space-y-2">
                                @forelse($rsvpPeople as $person)
                                    <div class="flex items-center text-sm text-green-700">
                                        <i class="fas fa-user mr-2"></i>{{ $person->name }}
                                        @if($person->wishlists->count() > 0)
                                            <span class="ml-auto text-xs bg-green-200 text-green-800 px-2 py-1 rounded">
                                                {{ $person->wishlists->count() }} items
                                            </span>
                                        @endif
                                    </div>
                                @empty
                                    <div class="text-sm text-green-600 italic">No YES responses yet</div>
                                @endforelse
                            </div>
                        </div>
                        
                        <!-- NO RSVPs -->
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <h4 class="text-md font-semibold text-red-800 mb-3">
                                <i class="fas fa-times-circle mr-2"></i>NO Responses ({{ $allPeople->filter(function($person) { return $person->rsvp === false; })->count() }})
                            </h4>
                            <div class="space-y-2">
                                @forelse($allPeople->filter(function($person) { return $person->rsvp === false; }) as $person)
                                    <div class="flex items-center text-sm text-red-700">
                                        <i class="fas fa-user mr-2"></i>{{ $person->name }}
                                    </div>
                                @empty
                                    <div class="text-sm text-red-600 italic">No NO responses</div>
                                @endforelse
                            </div>
                        </div>
                        
                        <!-- Pending RSVPs -->
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="text-md font-semibold text-yellow-800 mb-3">
                                <i class="fas fa-clock mr-2"></i>No Response ({{ $allPeople->whereNull('rsvp')->count() }})
                            </h4>
                            <div class="space-y-2">
                                @forelse($allPeople->whereNull('rsvp') as $person)
                                    <div class="flex items-center text-sm text-yellow-700">
                                        <i class="fas fa-user mr-2"></i>{{ $person->name }}
                                    </div>
                                @empty
                                    <div class="text-sm text-yellow-600 italic">Everyone has responded!</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>

        @if(!$allRsvpPeopleHaveWishlists && $rsvpPeople->count() > 0)
            <!-- Wishlist Import -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-semibold text-gray-800">
                        <i class="fas fa-file-import mr-2 text-blue-600"></i>Import Wishlists
                    </h2>
                </div>
            
                <div class="bg-blue-50 rounded-lg p-6 border border-blue-200">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fas fa-upload mr-2 text-blue-600"></i>Upload Wishlist File
                    </h3>
                    
                    <div class="mb-4 p-3 bg-blue-100 border border-blue-300 rounded-md">
                        <p class="text-sm text-blue-800">
                            <i class="fas fa-info-circle mr-2"></i>
                            <strong>CSV Format Expected:</strong> Item Name, Description, URL (one item per row, max 5 items)
                        </p>
                        <p class="text-xs text-blue-700 mt-1">
                            <strong>Required:</strong> Item Name and URL | <strong>Optional:</strong> Description
                        </p>
                        <p class="text-xs text-blue-700 mt-1">
                            Example: "Wireless Headphones,Noise-cancelling Bluetooth headphones,https://example.com/product"
                        </p>
                    </div>
                    
                    <form action="{{ route('wishlist.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label for="import_person_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    Select Person: <span class="text-red-500">*</span>
                                </label>
                                <select name="person_id" id="import_person_id" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                                        required>
                                    <option value="">Choose a person...</option>
                                    @forelse($peopleWithoutWishlists as $person)
                                        <option value="{{ $person->id }}">{{ $person->name }}</option>
                                    @empty
                                        <option value="" disabled>All people have wishlists imported</option>
                                    @endforelse
                                </select>
                            </div>
                            <div>
                                <label for="wishlist_file" class="block text-sm font-medium text-gray-700 mb-2">
                                    CSV File: <span class="text-red-500">*</span>
                                </label>
                                <input type="file" name="wishlist_file" id="wishlist_file" 
                                       accept=".csv,.txt"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                                       required>
                            </div>
                        </div>
                        
                        <div class="bg-yellow-50 border border-yellow-200 rounded-md p-3">
                            <p class="text-sm text-yellow-800">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                <strong>Warning:</strong> Importing will replace any existing wishlist items for the selected person.
                            </p>
                        </div>
                        
                        <button type="submit" 
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md transition duration-200 flex items-center justify-center">
                            <i class="fas fa-file-import mr-2"></i>Import Wishlist
                        </button>
                    </form>
                    
                    <!-- Import Status -->
                    <div class="mt-6 pt-4 border-t border-blue-200">
                        <h4 class="text-md font-semibold text-gray-800 mb-3">
                            <i class="fas fa-list-check mr-2 text-purple-600"></i>Import Status
                        </h4>
                        <div class="grid md:grid-cols-2 gap-4 mb-4">
                            <div class="bg-green-50 border border-green-200 rounded-md p-3">
                                <h5 class="text-sm font-semibold text-green-800 mb-2">
                                    <i class="fas fa-check-circle mr-1"></i>Wishlists Imported ({{ $rsvpPeople->filter(function($person) { return $person->wishlists->count() > 0; })->count() }})
                                </h5>
                                @foreach($rsvpPeople->filter(function($person) { return $person->wishlists->count() > 0; }) as $person)
                                    <div class="text-xs text-green-700 mb-1">
                                        <i class="fas fa-user mr-1"></i>{{ $person->name }} ({{ $person->wishlists->count() }} items)
                                    </div>
                                @endforeach
                                @if($rsvpPeople->filter(function($person) { return $person->wishlists->count() > 0; })->count() === 0)
                                    <div class="text-xs text-green-600 italic">No wishlists imported yet</div>
                                @endif
                            </div>
                            <div class="bg-orange-50 border border-orange-200 rounded-md p-3">
                                <h5 class="text-sm font-semibold text-orange-800 mb-2">
                                    <i class="fas fa-clock mr-1"></i>Pending Import ({{ $peopleWithoutWishlists->count() }})
                                </h5>
                                @foreach($peopleWithoutWishlists as $person)
                                    <div class="text-xs text-orange-700 mb-1">
                                        <i class="fas fa-user mr-1"></i>{{ $person->name }}
                                    </div>
                                @endforeach
                                @if($peopleWithoutWishlists->count() === 0)
                                    <div class="text-xs text-orange-600 italic">All wishlists imported!</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Sample CSV Download -->
                    <div class="mt-6 pt-4 border-t border-blue-200">
                        <h4 class="text-md font-semibold text-gray-800 mb-2">
                            <i class="fas fa-download mr-2 text-green-600"></i>Sample CSV Template
                        </h4>
                        <p class="text-sm text-gray-600 mb-3">Download a sample CSV file to see the expected format:</p>
                        <button onclick="downloadSampleCSV()" 
                                class="bg-green-600 hover:bg-green-700 text-white text-sm font-bold py-2 px-4 rounded transition duration-200">
                            <i class="fas fa-download mr-2"></i>Download Sample CSV
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- Footer -->
        <div class="text-center mt-12 text-gray-500">
            <p>&copy; {{ $currentYear }} Secret Santa System. Making holiday gift exchanges magical!</p>
        </div>
    </div>

    <script>
        function toggleRsvp() {
            const content = document.getElementById('rsvp-content');
            const icon = document.getElementById('rsvp-toggle-icon');
            
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
            } else {
                content.classList.add('hidden');
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            }
        }

        function downloadSampleCSV() {
            const csvContent = "Item,Description,URL\nWireless Headphones,Noise-cancelling Bluetooth headphones,https://example.com/headphones\nCoffee Mug,Personalized ceramic mug,https://example.com/mug\nBook,Latest bestseller novel,https://example.com/book";
            const blob = new Blob([csvContent], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'wishlist-sample.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
        }

        // Auto-refresh page when wishlist import completes to check if setup is done
        @if(session('success') && strpos(session('success'), 'wishlist') !== false)
            setTimeout(function() {
                window.location.reload();
            }, 2000);
        @endif
    </script>
</body>
</html>
