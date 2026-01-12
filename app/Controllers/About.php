<?php
namespace App\Controllers;

use App\Models\CharacterModel;

class About extends BaseController
{
    public function index()
    {
        $model = new CharacterModel();
        
        $data = [
            'title' => 'About - Twisted Wonderland',
            'page_title' => 'About Night Raven College',
            
            // Statistics
            'total_characters' => $model->countAll(),
            'student_count' => $model->where('role', 'student')->countAllResults(),
            'staff_count' => $model->where('role', 'staff')->countAllResults(),
            'housewarden_count' => $model->where('role', 'housewarden')->countAllResults(),
            'headmage_count' => $model->where('role', 'headmage')->countAllResults(),
            
            // Dormitory info
            'dormitories' => [
                [
                    'name' => 'Heartslabyul',
                    'color' => '#D32E8A',
                    'warden' => 'Riddle Rosehearts',
                    'theme' => 'Alice in Wonderland',
                    'description' => 'Dormitory of strict rules and order, based on the Queen of Hearts.'
                ],
                [
                    'name' => 'Savanaclaw',
                    'color' => '#F5A623',
                    'warden' => 'Leona Kingscholar',
                    'theme' => 'The Lion King',
                    'description' => 'Dormitory that values strength and follows the law of the jungle.'
                ],
                [
                    'name' => 'Octavinelle',
                    'color' => '#1E9EB3',
                    'warden' => 'Azul Ashengrotto',
                    'theme' => 'The Little Mermaid',
                    'description' => 'Dormitory of ambition and strategic thinking, based on the sea.'
                ],
                [
                    'name' => 'Scarabia',
                    'color' => '#00A86B',
                    'warden' => 'Kalim Al-Asim',
                    'theme' => 'Aladdin',
                    'description' => 'Dormitory that values generosity and celebration.'
                ],
                [
                    'name' => 'Pomefiore',
                    'color' => '#9C6ADE',
                    'warden' => 'Vil Schoenheit',
                    'theme' => 'Snow White',
                    'description' => 'Dormitory that pursues perfection in beauty and grace.'
                ],
                [
                    'name' => 'Ignihyde',
                    'color' => '#2D8CFF',
                    'warden' => 'Idia Shroud',
                    'theme' => 'Hercules',
                    'description' => 'Tech-focused dormitory that values privacy and innovation.'
                ],
                [
                    'name' => 'Diasomnia',
                    'color' => '#6A4C93',
                    'warden' => 'Malleus Draconia',
                    'theme' => 'Sleeping Beauty',
                    'description' => 'Mysterious dormitory with students skilled in ancient magic.'
                ],
                [
                    'name' => 'Ramshackle',
                    'color' => '#8C8C8C',
                    'warden' => 'Yuu (Prefect)',
                    'theme' => 'Haunted Mansion',
                    'description' => 'The abandoned dormitory where the main character resides.'
                ]
            ],
            
            // College info
            'college_info' => [
                'name' => 'Night Raven College',
                'motto' => 'With Pride and Talent, We Soar High',
                'headmage' => 'Dire Crowley',
                'location' => 'Sage\'s Island',
                'established' => 'Over 100 years ago',
                'selection' => 'Students are chosen by the Dark Mirror based on their "darkness"',
                'magic_stone' => 'The Dark Mirror'
            ],
            
            // Magic system
            'magic_system' => [
                'Elemental Magic' => ['Fire', 'Water', 'Earth', 'Wind', 'Lightning', 'Ice'],
                'Specialized Magic' => ['Plant', 'Poison', 'Shadow', 'Light', 'Time', 'Space', 'Healing', 'Illusion'],
                'Unique Magic' => 'Each student may develop a signature spell unique to their personality'
            ]
        ];
        
        return view('about', $data);
    }
}