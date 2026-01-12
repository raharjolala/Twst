<?php
namespace App\Controllers;

use App\Models\CharacterModel;

class Characters extends BaseController
{
    protected $model;
    
    public function __construct()
    {
        $this->model = new CharacterModel();
        helper(['form', 'url']);
    }
    
    // ========== INDEX ==========
   public function index()
{
    try {
        $filter = $this->request->getGet('filter');
        $search = $this->request->getGet('search');
        
        // Start query builder
        $query = $this->model;
        
        // Apply search - FIX: Use groupStart() for proper OR grouping
        if (!empty($search)) {
            $query = $query->groupStart()
                          ->like('name', $search)
                          ->orLike('japanese_name', $search)
                          ->orLike('dormitory', $search)
                          ->orLike('magic_type', $search)
                          ->orLike('personality', $search)
                          ->groupEnd();
        }
        
        // Apply filter - FIX: Clear previous where if needed
        if (!empty($filter)) {
            $validRoles = ['student', 'staff', 'housewarden', 'headmage'];
            if (in_array($filter, $validRoles)) {
                $query = $query->where('role', $filter);
            } else {
                // Check if filter is a valid dormitory
                $validDorms = ['Heartslabyul', 'Savanaclaw', 'Octavinelle', 'Scarabia', 
                              'Pomefiore', 'Ignihyde', 'Diasomnia', 'Ramshackle', 'Staff'];
                if (in_array($filter, $validDorms)) {
                    $query = $query->where('dormitory', $filter);
                }
            }
        }
        
        // Get characters with sorting
        $characters = $query->orderBy('name', 'ASC')->findAll();
        
        // Format for display
        foreach ($characters as &$char) {
            $char = $this->formatCharacterForDisplay($char);
        }
        
        // Get housewardens (for sidebar) - use fresh query
        $housewardens = $this->model->where('role', 'housewarden')
                                   ->orderBy('name', 'ASC')
                                   ->findAll();
        foreach ($housewardens as &$warden) {
            $warden = $this->formatCharacterForDisplay($warden);
        }
        
        // Get stats - use fresh queries
        $totalCharacters = $this->model->countAll();
        $studentsCount = $this->model->where('role', 'student')->countAllResults();
        $staffCount = $this->model->where('role', 'staff')->orWhere('role', 'headmage')->countAllResults();
        $housewardensCount = $this->model->where('role', 'housewarden')->countAllResults();
        
        // Get all dormitories for filter dropdown
        $allDormitories = ['Heartslabyul', 'Savanaclaw', 'Octavinelle', 'Scarabia', 
                          'Pomefiore', 'Ignihyde', 'Diasomnia', 'Ramshackle', 'Staff'];
        
        $data = [
            'title' => 'Characters - Twisted Wonderland',
            'page_title' => 'Night Raven College Archives',
            'characters' => $characters,
            'housewardens' => $housewardens,
            'filter' => $filter,
            'search' => $search,
            'total_characters' => $totalCharacters,
            'students_count' => $studentsCount,
            'staff_count' => $staffCount,
            'housewardens_count' => $housewardensCount,
            'all_dormitories' => $allDormitories // Add this for dorm filter
        ];
        
        return view('characters/list', $data);
        
    } catch (\Exception $e) {
        // For debugging
        die("ERROR in index(): " . $e->getMessage() . "<pre>" . $e->getTraceAsString() . "</pre>");
    }
}
    
    // ========== HELPER METHODS ==========
    
    /**
     * Format character for display - FIXED!
     */
    private function formatCharacterForDisplay($character)
    {
        if (!is_array($character)) {
            return $character;
        }
        
        // Format birthday for display - FIXED!
        if (!empty($character['birthday']) && $character['birthday'] != '0000-00-00') {
            $dateParts = explode('-', $character['birthday']);
            
            // Format bisa jadi: "MM-DD" atau "02-14"
            if (count($dateParts) >= 2) {
                $month = (int)ltrim($dateParts[0], '0');  // Index 0 untuk MM
                $day = (int)ltrim($dateParts[1], '0');    // Index 1 untuk DD
                
                $monthNames = [
                    1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                    5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                    9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
                ];
                
                if (isset($monthNames[$month])) {
                    $character['birthday_display'] = $monthNames[$month] . ' ' . $day;
                } else {
                    $character['birthday_display'] = '';
                }
            } else {
                $character['birthday_display'] = '';
            }
        } else {
            $character['birthday_display'] = '';
        }
        
        // Format height
        if (!empty($character['height'])) {
            $character['height_display'] = number_format($character['height'], 1) . ' cm';
        } else {
            $character['height_display'] = 'Not specified';
        }
        
        // Format dates
        if (!empty($character['created_at'])) {
            $character['formatted_created'] = date('F d, Y', strtotime($character['created_at']));
        } else {
            $character['formatted_created'] = 'Unknown';
        }
        
        if (!empty($character['updated_at'])) {
            $character['formatted_updated'] = date('F d, Y', strtotime($character['updated_at']));
        } else {
            $character['formatted_updated'] = 'Never';
        }
        
        return $character;
    }
    
    /**
     * Format birthday for database - FIXED!
     */
    private function formatBirthday($month, $day)
    {
        if (empty($month) || empty($day)) {
            return null;
        }
        
        $month = str_pad($month, 2, '0', STR_PAD_LEFT);
        $day = str_pad($day, 2, '0', STR_PAD_LEFT);
        
        // Format: MM-DD (bukan 0000-MM-DD)
        return $month . '-' . $day;
    }
    
    /**
     * Parse birthday for edit form - FIXED!
     */
    private function parseBirthdayForForm($birthday)
    {
        if (empty($birthday)) {
            return ['month' => '', 'day' => ''];
        }
        
        $parts = explode('-', $birthday);
        if (count($parts) >= 2) {
            // Format: MM-DD
            return [
                'month' => (int)ltrim($parts[0], '0'),
                'day' => (int)ltrim($parts[1], '0')
            ];
        }
        
        return ['month' => '', 'day' => ''];
    }
    
    // ========== SIMPLE VERSION OF OTHER METHODS ==========
    
    public function detail($id)
    {
        try {
            $character = $this->model->find($id);
            
            if (!$character) {
                return redirect()->to('/characters')->with('error', 'Character not found');
            }
            
            $character = $this->formatCharacterForDisplay($character);
            
            $data = [
                'title' => $character['name'] . ' - Twisted Wonderland',
                'character' => $character
            ];
            
            return view('characters/detail', $data);
            
        } catch (\Exception $e) {
            die("ERROR in detail(): " . $e->getMessage());
        }
    }
    
    public function create()
    {
        $data = [
            'title' => 'Add Character - Twisted Wonderland',
            'character' => [
                'name' => '',
                'japanese_name' => '',
                'role' => '',
                'dormitory' => '',
                'school_year' => '',
                'birthday_month' => '',
                'birthday_day' => '',
                'height' => '',
                'magic_type' => '',
                'unique_magic' => '',
                'personality' => '',
                'background' => '',
                'image_url' => '',
                'status' => 'active'
            ]
        ];
        
        return view('characters/create', $data);
    }
    
    public function store()
{
    try {
        $data = $this->request->getPost();
        
        // Let the model handle birthday formatting
        // Just pass the raw data
        
        // Save
        if ($this->model->save($data)) {
            return redirect()->to('/characters')->with('success', 'Character added successfully!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to save character.');
        }
        
    } catch (\Exception $e) {
        // Enable debugging to see the actual error
        die("ERROR in store(): " . $e->getMessage() . "<br>" . $e->getTraceAsString());
    }
}
    
    public function edit($id)
    {
        try {
            $character = $this->model->find($id);
            
            if (!$character) {
                return redirect()->to('/characters')->with('error', 'Character not found');
            }
            
            // Parse birthday
            $birthdayParsed = $this->parseBirthdayForForm($character['birthday'] ?? '');
            $character['birthday_month'] = $birthdayParsed['month'];
            $character['birthday_day'] = $birthdayParsed['day'];
            
            $data = [
                'title' => 'Edit ' . $character['name'] . ' - Twisted Wonderland',
                'character' => $character
            ];
            
            return view('characters/edit', $data);
            
        } catch (\Exception $e) {
            die("ERROR in edit(): " . $e->getMessage());
        }
    }
    
    public function update($id)
    {
        try {
            $data = $this->request->getPost();
            
            // Format birthday
            if (!empty($data['birthday_month']) && !empty($data['birthday_day'])) {
                $data['birthday'] = $this->formatBirthday($data['birthday_month'], $data['birthday_day']);
            } else {
                $data['birthday'] = null;
            }
            
            // Clean up
            unset($data['birthday_month'], $data['birthday_day']);
            
            // Update
            if ($this->model->update($id, $data)) {
                return redirect()->to('/characters/detail/' . $id)->with('success', 'Character updated successfully!');
            } else {
                return redirect()->back()->withInput()->with('error', 'Failed to update character.');
            }
            
        } catch (\Exception $e) {
            die("ERROR in update(): " . $e->getMessage());
        }
    }
    
    public function delete($id)
    {
        try {
            $character = $this->model->find($id);
            
            if (!$character) {
                return redirect()->to('/characters')->with('error', 'Character not found');
            }
            
            $data = [
                'title' => 'Delete ' . $character['name'] . ' - Twisted Wonderland',
                'character' => $this->formatCharacterForDisplay($character)
            ];
            
            return view('characters/delete', $data);
            
        } catch (\Exception $e) {
            die("ERROR in delete(): " . $e->getMessage());
        }
    }
    
    public function destroy($id)
    {
        try {
            if ($this->model->delete($id)) {
                return redirect()->to('/characters')->with('success', 'Character deleted successfully!');
            } else {
                return redirect()->to('/characters/detail/' . $id)->with('error', 'Failed to delete character.');
            }
            
        } catch (\Exception $e) {
            die("ERROR in destroy(): " . $e->getMessage());
        }
    }
    
    // Dormitory info method tetap sama
    private function getDormitoryInfo($dormitory)
    {
        $dormitories = [
            'Heartslabyul' => ['warden' => 'Riddle Rosehearts', 'theme' => 'Queen of Hearts'],
            'Savanaclaw' => ['warden' => 'Leona Kingscholar', 'theme' => 'Scar'],
            'Octavinelle' => ['warden' => 'Azul Ashengrotto', 'theme' => 'Ursula'],
            'Scarabia' => ['warden' => 'Kalim Al-Asim', 'theme' => 'Jafar'],
            'Pomefiore' => ['warden' => 'Vil Schoenheit', 'theme' => 'The Evil Queen'],
            'Ignihyde' => ['warden' => 'Idia Shroud', 'theme' => 'Hades'],
            'Diasomnia' => ['warden' => 'Malleus Draconia', 'theme' => 'Maleficent'],
            'Ramshackle' => ['warden' => 'Yuuken', 'theme' => 'Abandoned'],
            'Staff' => ['warden' => 'Dire Crowley', 'theme' => 'Administration']
        ];
        
        return $dormitories[$dormitory] ?? ['warden' => 'Unknown', 'theme' => 'Not specified'];
    }
}