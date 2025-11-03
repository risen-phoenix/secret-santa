<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Person;
use App\Models\Assignment;
use App\Models\Wishlist;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\SecretSantaAssignment;
use Illuminate\Support\Facades\Validator;
use Smalot\PdfParser\Parser;

class SecretSantaController extends Controller
{
    /**
     * Get common data used across multiple methods
     */
    private function getCommonData()
    {
        $currentYear = date('Y');
        $allPeople = Person::active()->get();
        $rsvpPeople = Person::active()->rsvp()->get();
        $peopleWithoutWishlists = Person::active()->rsvp()
            ->whereDoesntHave('wishlists')
            ->get();
        
        $everyoneHasRsvp = $allPeople->whereNull('rsvp')->count() === 0;
        $allRsvpPeopleHaveWishlists = $rsvpPeople->count() > 0 && $peopleWithoutWishlists->count() === 0;
        $setupComplete = $everyoneHasRsvp && $allRsvpPeopleHaveWishlists;
        
        return compact('currentYear', 'allPeople', 'rsvpPeople', 'peopleWithoutWishlists', 
                      'everyoneHasRsvp', 'allRsvpPeopleHaveWishlists', 'setupComplete');
    }
    
    public function landing()
    {
        $peopleCount = Person::active()->count();
        $currentYear = date('Y');
        
        return view('landing', compact('peopleCount', 'currentYear'));
    }
    
    public function setup()
    {
        $data = $this->getCommonData();
        
        // If setup is complete, redirect to dashboard
        if ($data['setupComplete']) {
            return redirect()->route('secret-santa.index')->with('success', 'Setup complete! Ready for Secret Santa assignments.');
        }
        
        return view('setup', $data);
    }
    
    public function index()
    {
        $currentYear = date('Y');
        $availablePeople = Person::availableForYear($currentYear)->get();
        $assignments = Assignment::with(['giver', 'receiver'])
            ->where('assignment_year', $currentYear)
            ->orderBy('assigned_at', 'desc')
            ->get();
        
        // Get setup status to show correct completion state
        $setupData = $this->getCommonData();
        
        return view('secret-santa.index', [
            'currentYear' => $currentYear,
            'availablePeople' => $availablePeople,
            'assignments' => $assignments,
            'setupComplete' => $setupData['setupComplete'],
            'everyoneHasRsvp' => $setupData['everyoneHasRsvp'],
            'allRsvpPeopleHaveWishlists' => $setupData['allRsvpPeopleHaveWishlists'],
            'rsvpPeople' => $setupData['rsvpPeople'],
            'peopleWithoutWishlists' => $setupData['peopleWithoutWishlists']
        ]);
    }
    
    public function assign(Request $request)
    {
        $request->validate([
            'giver_id' => 'required|exists:people,id'
        ]);
        
        $currentYear = date('Y');
        $giverId = $request->giver_id;
        
        // Check if person already has assignment this year
        $existingAssignment = Assignment::where('giver_id', $giverId)
            ->where('assignment_year', $currentYear)
            ->first();
            
        if ($existingAssignment) {
            return back()->with('error', 'This person already has a Secret Santa assignment for this year!');
        }
        
        // Get available receivers (excluding the giver and people already assigned)
        $availableReceivers = Person::active()
            ->where('id', '!=', $giverId)
            ->whereDoesntHave('receivedAssignments', function ($q) use ($currentYear) {
                $q->where('assignment_year', $currentYear);
            })
            ->get();
            
        if ($availableReceivers->isEmpty()) {
            return back()->with('error', 'No available people to assign as Secret Santa!');
        }
        
        // Randomly select a receiver
        $receiver = $availableReceivers->random();
        
        // Create the assignment
        $assignment = Assignment::create([
            'giver_id' => $giverId,
            'receiver_id' => $receiver->id,
            'assignment_year' => $currentYear,
            'assigned_at' => now()
        ]);
        
        $giver = Person::find($giverId);
        
        // Load the assignment with receiver and their wishlist
        $assignment->load(['receiver.wishlists' => function($query) {
            $query->orderBy('priority');
        }]);
        
        // Send email to the giver with their assignment
        try {
            Mail::to($giver->email)->send(new SecretSantaAssignment($assignment));
            $emailStatus = " An email has been sent to {$giver->email} with the assignment details.";
        } catch (\Exception $e) {
            $emailStatus = " Note: Email could not be sent - please check your mail configuration.";
        }
        
        return back()->with('success', "{$giver->name} has been assigned {$receiver->name} as their Secret Santa!{$emailStatus}");
    }
    
    public function reset(Request $request)
    {
        $currentYear = date('Y');
        
        Assignment::where('assignment_year', $currentYear)->delete();
        
        return back()->with('success', 'All assignments for this year have been reset!');
    }
    
    public function addWishlistItem(Request $request)
    {
        $request->validate([
            'person_id' => 'required|exists:people,id',
            'item' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'url' => 'nullable|url|max:500'
        ]);
        
        $personId = $request->person_id;
        $currentItemCount = Wishlist::where('person_id', $personId)->count();
        
        if ($currentItemCount >= Wishlist::getMaxItemsPerPerson()) {
            return back()->with('error', 'Maximum of ' . Wishlist::getMaxItemsPerPerson() . ' wishlist items allowed per person!');
        }
        
        $nextPriority = $currentItemCount + 1;
        
        Wishlist::create([
            'person_id' => $personId,
            'item' => $request->item,
            'description' => $request->description,
            'price' => $request->price,
            'url' => $request->url,
            'priority' => $nextPriority
        ]);
        
        $person = Person::find($personId);
        return back()->with('success', "Wishlist item added for {$person->name}!");
    }
    
    public function removeWishlistItem(Request $request)
    {
        $request->validate([
            'wishlist_id' => 'required|exists:wishlists,id'
        ]);
        
        $wishlistItem = Wishlist::find($request->wishlist_id);
        $personId = $wishlistItem->person_id;
        $removedPriority = $wishlistItem->priority;
        
        $wishlistItem->delete();
        
        // Reorder remaining items
        Wishlist::where('person_id', $personId)
            ->where('priority', '>', $removedPriority)
            ->decrement('priority');
        
        return back()->with('success', 'Wishlist item removed!');
    }
    
    public function importWishlist(Request $request)
    {
        $request->validate([
            'person_id' => 'required|exists:people,id',
            'wishlist_file' => 'required|file|mimes:csv,txt|max:2048'
        ]);
        
        $personId = $request->person_id;
        $file = $request->file('wishlist_file');
        
        // Clear existing wishlist for this person
        Wishlist::where('person_id', $personId)->delete();
        
        // Read and parse CSV file
        $csvData = file_get_contents($file->getRealPath());
        $rows = array_map('str_getcsv', explode("\n", $csvData));
        
        // Remove empty rows
        $rows = array_filter($rows, function($row) {
            return !empty(array_filter($row));
        });
        
        if (empty($rows)) {
            return back()->with('error', 'The uploaded file is empty or invalid.');
        }
        
        // Check if first row contains headers (skip if it does)
        $firstRow = $rows[0];
        $hasHeaders = false;
        if (count($firstRow) > 0 && (
            stripos($firstRow[0], 'item') !== false || 
            stripos($firstRow[0], 'name') !== false ||
            stripos($firstRow[0], 'product') !== false
        )) {
            $hasHeaders = true;
            array_shift($rows); // Remove header row
        }
        
        $importedCount = 0;
        $maxItems = Wishlist::getMaxItemsPerPerson();
        
        foreach ($rows as $index => $row) {
            if ($importedCount >= $maxItems) {
                break; // Stop at max items
            }
            
            // Skip empty rows
            if (empty(array_filter($row))) {
                continue;
            }
            
            // Parse row data (expecting: item, description, url)
            $item = trim($row[0] ?? '');
            $description = trim($row[1] ?? '');
            $url = trim($row[2] ?? '');
            
            // Skip if no item name (required)
            if (empty($item)) {
                continue;
            }
            
            // Validate and require URL
            if (empty($url) || !filter_var($url, FILTER_VALIDATE_URL)) {
                continue; // Skip items without valid URLs since URL is now required
            }
            
            // Create wishlist item
            Wishlist::create([
                'person_id' => $personId,
                'item' => $item,
                'description' => $description ?: null,
                'url' => $url,
                'priority' => $importedCount + 1
            ]);
            
            $importedCount++;
        }
        
        $person = Person::find($personId);
        
        if ($importedCount === 0) {
            return back()->with('error', 'No valid items found in the uploaded file.');
        }
        
        // Check if setup is now complete
        $allPeople = Person::active()->get();
        $rsvpPeople = Person::active()->rsvp()->get();
        $peopleWithoutWishlists = Person::active()->rsvp()
            ->whereDoesntHave('wishlists')
            ->get();
        
        $everyoneHasRsvp = $allPeople->whereNull('rsvp')->count() === 0;
        $allRsvpPeopleHaveWishlists = $rsvpPeople->count() > 0 && $peopleWithoutWishlists->count() === 0;
        
        if ($everyoneHasRsvp && $allRsvpPeopleHaveWishlists) {
            return redirect()->route('secret-santa.index')->with('success', "Successfully imported {$importedCount} wishlist items for {$person->name}! Setup complete - ready for assignments!");
        }
        
        return back()->with('success', "Successfully imported {$importedCount} wishlist items for {$person->name}!");
    }
    
    public function toggleRsvp(Request $request)
    {
        $request->validate([
            'person_id' => 'required|exists:people,id',
            'rsvp_status' => 'required|in:yes,no'
        ]);
        
        $person = Person::find($request->person_id);
        $person->rsvp = $request->rsvp_status === 'yes' ? true : false;
        $person->save();
        
        $status = $person->rsvp ? 'confirmed as YES' : 'set to NO';
        
        // Check if setup is now complete
        $allPeople = Person::active()->get();
        $rsvpPeople = Person::active()->rsvp()->get();
        $peopleWithoutWishlists = Person::active()->rsvp()
            ->whereDoesntHave('wishlists')
            ->get();
        
        $everyoneHasRsvp = $allPeople->whereNull('rsvp')->count() === 0;
        $allRsvpPeopleHaveWishlists = $rsvpPeople->count() > 0 && $peopleWithoutWishlists->count() === 0;
        
        if ($everyoneHasRsvp && $allRsvpPeopleHaveWishlists) {
            return redirect()->route('secret-santa.index')->with('success', "{$person->name}'s RSVP has been {$status}! Setup complete - ready for assignments!");
        }
        
        return back()->with('success', "{$person->name}'s RSVP has been {$status}!");
    }
    
    public function importPeople(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'people_file' => 'required|file|mimes:csv,pdf,txt|max:10240', // 10MB max
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $file = $request->file('people_file');
        $extension = $file->getClientOriginalExtension();
        $importedCount = 0;
        $errors = [];

        try {
            if (in_array($extension, ['csv', 'txt'])) {
                // Handle CSV files
                $csvData = file_get_contents($file->getRealPath());
                $rows = array_map('str_getcsv', explode("\n", $csvData));
                
                // Remove empty rows
                $rows = array_filter($rows, function($row) {
                    return !empty(array_filter($row));
                });

                if (empty($rows)) {
                    return back()->with('error', 'The uploaded file is empty or invalid.');
                }

                // Check if first row contains headers (skip if it does)
                $firstRow = $rows[0];
                if (count($firstRow) > 0 && (
                    stripos($firstRow[0], 'name') !== false || 
                    stripos($firstRow[0], 'email') !== false ||
                    stripos($firstRow[1] ?? '', 'email') !== false
                )) {
                    array_shift($rows); // Remove header row
                }

                foreach ($rows as $index => $row) {
                    if (count($row) < 2) {
                        $errors[] = "Row " . ($index + 1) . ": Missing name or email";
                        continue;
                    }

                    $name = trim($row[0] ?? '');
                    $email = trim($row[1] ?? '');

                    if (empty($name) || empty($email)) {
                        $errors[] = "Row " . ($index + 1) . ": Name and email are required";
                        continue;
                    }

                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $errors[] = "Row " . ($index + 1) . ": Invalid email format - {$email}";
                        continue;
                    }

                    // Check if person already exists
                    $existingPerson = Person::where('email', $email)->first();
                    if ($existingPerson) {
                        $errors[] = "Row " . ($index + 1) . ": Person with email {$email} already exists";
                        continue;
                    }

                    // Create new person
                    Person::create([
                        'name' => $name,
                        'email' => $email,
                        'is_active' => true,
                        'rsvp' => null
                    ]);

                    $importedCount++;
                }

            } elseif ($extension === 'pdf') {
                // Handle PDF files
                $parser = new Parser();
                $pdf = $parser->parseFile($file->getRealPath());
                $text = $pdf->getText();

                // Extract email addresses using regex
                preg_match_all('/([a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,})/', $text, $emailMatches);
                $emails = $emailMatches[1];

                if (empty($emails)) {
                    return back()->with('error', 'No email addresses found in the PDF file.');
                }

                // Try to extract names (this is more complex and may not be perfect)
                $lines = explode("\n", $text);
                $nameEmailPairs = [];

                foreach ($emails as $email) {
                    // Find the line containing this email
                    foreach ($lines as $line) {
                        if (strpos($line, $email) !== false) {
                            // Try to extract name from the same line
                            $cleanLine = trim(str_replace($email, '', $line));
                            $cleanLine = preg_replace('/[^a-zA-Z\s]/', '', $cleanLine);
                            $cleanLine = trim($cleanLine);
                            
                            if (!empty($cleanLine) && strlen($cleanLine) > 2) {
                                $nameEmailPairs[] = ['name' => $cleanLine, 'email' => $email];
                                break;
                            }
                        }
                    }
                }

                // If we couldn't extract names, create entries with email as name
                if (empty($nameEmailPairs)) {
                    foreach ($emails as $email) {
                        $nameEmailPairs[] = ['name' => explode('@', $email)[0], 'email' => $email];
                    }
                }

                foreach ($nameEmailPairs as $index => $pair) {
                    $name = trim($pair['name']);
                    $email = trim($pair['email']);

                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $errors[] = "Entry " . ($index + 1) . ": Invalid email format - {$email}";
                        continue;
                    }

                    // Check if person already exists
                    $existingPerson = Person::where('email', $email)->first();
                    if ($existingPerson) {
                        $errors[] = "Entry " . ($index + 1) . ": Person with email {$email} already exists";
                        continue;
                    }

                    // Create new person
                    Person::create([
                        'name' => $name,
                        'email' => $email,
                        'is_active' => true,
                        'rsvp' => null
                    ]);

                    $importedCount++;
                }
            }

        } catch (\Exception $e) {
            return back()->with('error', 'Error processing file: ' . $e->getMessage());
        }

        $message = "Successfully imported {$importedCount} people.";
        if (!empty($errors)) {
            $message .= " " . count($errors) . " entries had errors.";
        }

        if ($importedCount > 0) {
            return redirect()->route('setup')->with('success', $message);
        } else {
            return back()->with('error', 'No people were imported. Please check your file format.');
        }
    }
}
