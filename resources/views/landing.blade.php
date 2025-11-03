<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secret Santa System - Welcome</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-red-50 to-green-50 min-h-screen">
    @include('components.progress-nav')
    
    <div class="container mx-auto px-4 py-8">
        <!-- Hero Section -->
        <div class="text-center mb-12">
            <h1 class="text-5xl font-bold text-green-800 mb-4">
                <i class="fas fa-gifts mr-4"></i>Secret Santa System
            </h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto mb-6">
                Welcome to our automated Secret Santa assignment system! Easily manage your holiday gift exchange with our simple, secure platform.
            </p>
            
            @if($peopleCount > 0)
                <div class="inline-flex items-center bg-blue-50 border border-blue-200 rounded-lg px-4 py-2">
                    <i class="fas fa-users text-blue-600 mr-2"></i>
                    <span class="text-blue-800 font-semibold">{{ $peopleCount }} people ready for setup</span>
                </div>
            @endif
        </div>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 max-w-4xl mx-auto" role="alert">
                <div class="flex">
                    <div class="py-1"><i class="fas fa-check-circle mr-2"></i></div>
                    <div>{{ session('success') }}</div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 max-w-4xl mx-auto" role="alert">
                <div class="flex">
                    <div class="py-1"><i class="fas fa-exclamation-circle mr-2"></i></div>
                    <div>{{ session('error') }}</div>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 max-w-4xl mx-auto" role="alert">
                <div class="flex">
                    <div class="py-1"><i class="fas fa-exclamation-circle mr-2"></i></div>
                    <div>
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <!-- How It Works Section -->
        <div class="max-w-6xl mx-auto mb-12">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">
                <i class="fas fa-question-circle mr-2 text-blue-600"></i>How It Works
            </h2>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Step 1 -->
                <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                    <div class="bg-blue-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-upload text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">1. Import Guest List</h3>
                    <p class="text-gray-600">
                        Upload a CSV or PDF file containing names and email addresses of all participants. Our system will automatically extract the information.
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                    <div class="bg-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-check-circle text-2xl text-green-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">2. Manage RSVPs</h3>
                    <p class="text-gray-600">
                        Track who's participating and collect wishlist information from each person to make gift-giving easier.
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                    <div class="bg-purple-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-magic text-2xl text-purple-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">3. Automatic Assignment</h3>
                    <p class="text-gray-600">
                        Our system randomly assigns Secret Santa pairs and automatically sends email notifications with gift recipient details.
                    </p>
                </div>
            </div>
        </div>

        <!-- Import Section -->
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
                    <i class="fas fa-users mr-2 text-green-600"></i>Import Your Guest List
                </h2>

                @if($peopleCount > 0)
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                        <div class="flex items-center">
                            <i class="fas fa-info-circle text-blue-600 text-xl mr-3"></i>
                            <div>
                                <p class="text-blue-800 font-semibold">{{ $peopleCount }} people already in system</p>
                                <p class="text-blue-700 text-sm">You can import additional people or proceed to the dashboard to manage existing participants.</p>
                            </div>
                        </div>
                        <div class="mt-4 flex gap-3">
                            <a href="{{ route('setup') }}" 
                               class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition duration-200 inline-flex items-center">
                                <i class="fas fa-cogs mr-2"></i>Setup RSVPs & Wishlists
                            </a>
                            <a href="{{ route('secret-santa.index') }}" 
                               class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200 inline-flex items-center">
                                <i class="fas fa-tachometer-alt mr-2"></i>Go to Dashboard
                            </a>
                        </div>
                    </div>
                @endif

                <form action="{{ route('import.people') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    
                    <!-- File Upload -->
                    <div>
                        <label for="people_file" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-file mr-1"></i>Select File (CSV or PDF): <span class="text-red-500">*</span>
                        </label>
                        <input type="file" 
                               name="people_file" 
                               id="people_file" 
                               accept=".csv,.pdf,.txt"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500" 
                               required>
                        <p class="text-xs text-gray-500 mt-1">
                            Supported formats: CSV, PDF, TXT (Max size: 10MB)
                        </p>
                    </div>

                    <!-- File Format Instructions -->
                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- CSV Instructions -->
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <h4 class="font-semibold text-green-800 mb-2">
                                <i class="fas fa-file-csv mr-2"></i>CSV Format
                            </h4>
                            <p class="text-sm text-green-700 mb-2">
                                Expected format: Name, Email (one person per row)
                            </p>
                            <div class="bg-white rounded border p-2 text-xs font-mono">
                                John Doe, john@example.com<br>
                                Jane Smith, jane@example.com<br>
                                Bob Johnson, bob@example.com
                            </div>
                            <p class="text-xs text-green-600 mt-2">
                                Headers are optional and will be automatically detected.
                            </p>
                        </div>

                        <!-- PDF Instructions -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <h4 class="font-semibold text-blue-800 mb-2">
                                <i class="fas fa-file-pdf mr-2"></i>PDF Format
                            </h4>
                            <p class="text-sm text-blue-700 mb-2">
                                Our system will automatically extract email addresses and attempt to find associated names.
                            </p>
                            <div class="bg-white rounded border p-2 text-xs">
                                Works best with:<br>
                                • Contact lists<br>
                                • Email directories<br>
                                • Participant rosters
                            </div>
                            <p class="text-xs text-blue-600 mt-2">
                                If names can't be extracted, we'll use the email username.
                            </p>
                        </div>
                    </div>

                    <!-- Sample CSV Download -->
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <h4 class="font-semibold text-gray-800 mb-2">
                            <i class="fas fa-download mr-2 text-green-600"></i>Need a Template?
                        </h4>
                        <p class="text-sm text-gray-600 mb-3">Download a sample CSV file to see the expected format:</p>
                        <button type="button" 
                                onclick="downloadSampleCSV()" 
                                class="bg-green-600 hover:bg-green-700 text-white text-sm font-bold py-2 px-4 rounded transition duration-200">
                            <i class="fas fa-download mr-2"></i>Download Sample CSV
                        </button>
                    </div>

                    <!-- Submit Button -->
                    <div class="text-center">
                        <button type="submit" 
                                class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-lg transition duration-200 flex items-center justify-center mx-auto text-lg">
                            <i class="fas fa-upload mr-2"></i>Import Guest List
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Features Section -->
        <div class="max-w-6xl mx-auto mt-12">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">
                <i class="fas fa-star mr-2 text-yellow-500"></i>System Features
            </h2>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Feature 1 -->
                <div class="bg-white rounded-lg shadow p-6 text-center">
                    <i class="fas fa-envelope text-3xl text-blue-600 mb-3"></i>
                    <h4 class="font-semibold text-gray-800 mb-2">Email Notifications</h4>
                    <p class="text-sm text-gray-600">Automatic email alerts with assignment details</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white rounded-lg shadow p-6 text-center">
                    <i class="fas fa-list text-3xl text-green-600 mb-3"></i>
                    <h4 class="font-semibold text-gray-800 mb-2">Wishlist Management</h4>
                    <p class="text-sm text-gray-600">Import and manage participant wishlists</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white rounded-lg shadow p-6 text-center">
                    <i class="fas fa-calendar-check text-3xl text-purple-600 mb-3"></i>
                    <h4 class="font-semibold text-gray-800 mb-2">RSVP Tracking</h4>
                    <p class="text-sm text-gray-600">Track who's participating in the exchange</p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-white rounded-lg shadow p-6 text-center">
                    <i class="fas fa-shield-alt text-3xl text-red-600 mb-3"></i>
                    <h4 class="font-semibold text-gray-800 mb-2">Secure & Private</h4>
                    <p class="text-sm text-gray-600">Assignments are kept secret until revealed</p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-12 text-gray-500">
            <p>&copy; {{ $currentYear }} Secret Santa System. Making holiday gift exchanges magical!</p>
        </div>
    </div>

    <script>
        function downloadSampleCSV() {
            const csvContent = "Name,Email\nJohn Doe,john@example.com\nJane Smith,jane@example.com\nBob Johnson,bob@example.com\nAlice Brown,alice@example.com\nCharlie Wilson,charlie@example.com";
            const blob = new Blob([csvContent], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'secret-santa-sample.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
        }
    </script>
</body>
</html>
