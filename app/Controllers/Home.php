<?php
namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $characterModel = new \App\Models\CharacterModel();
        
        // Statistics
        $totalCharacters = $characterModel->countAll();
        $students = $characterModel->where('role', 'student')->countAllResults();
        $staff = $characterModel->where('role', 'staff')->countAllResults();
        $housewardens = $characterModel->where('role', 'housewarden')->countAllResults();
        
        // Recent characters
        $recentCharacters = $characterModel->orderBy('created_at', 'DESC')->limit(6)->findAll();
        
        // Housewardens
        $housewardenList = $characterModel->where('role', 'housewarden')->findAll();
        
        $data = [
            'title' => 'Twisted Wonderland - Night Raven College',
            'page_title' => 'Night Raven College Archives',
            'total_characters' => $totalCharacters,
            'students' => $students,
            'staff' => $staff,
            'housewardens_count' => $housewardens,
            'recent_characters' => $recentCharacters,
            'housewardens' => $housewardenList,
            'statistics' => [
                'dormitories' => 8,
                'magic_types' => 12,
                'years_active' => 3
            ]
        ];
        
        return view('home', $data);
    }
}