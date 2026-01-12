<?php
namespace App\Models;

use CodeIgniter\Model;

class CharacterModel extends Model
{
    protected $table = 'characters';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    // Remove birthday_month and birthday_day from allowedFields
    protected $allowedFields = [
        'name',
        'japanese_name',
        'role',
        'status',
        'dormitory', 
        'school_year',
        'birthday',      // Store as MM-DD (e.g., "02-14")
        'height',
        'magic_type',
        'unique_magic',
        'personality',
        'background',
        'image_url'
        // Don't include created_at, updated_at
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    // Validation rules
    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[255]',
        'role' => 'required|in_list[student,housewarden,staff,headmage]',
        'status' => 'permit_empty|in_list[active,inactive,graduated]',
        'dormitory' => 'permit_empty|in_list[Heartslabyul,Savanaclaw,Octavinelle,Scarabia,Pomefiore,Ignihyde,Diasomnia,Ramshackle,Staff]',
        'school_year' => 'permit_empty|in_list[1,2,3]',
        'birthday' => 'permit_empty|regex_match[/^\d{2}-\d{2}$/]', // MM-DD format
        'height' => 'permit_empty|decimal',
        'magic_type' => 'permit_empty|max_length[100]',
        'image_url' => 'permit_empty|valid_url_strict'
    ];
    
    protected $validationMessages = [
        'birthday.regex_match' => 'Birthday must be in MM-DD format (e.g., 02-14)'
    ];
    
    protected $skipValidation = false;
    
    /**
     * Format birthday before saving (if needed)
     * This is called automatically on insert/update
     */
    protected function beforeInsert(array $data)
    {
        return $this->formatBirthdayField($data);
    }
    
    protected function beforeUpdate(array $data)
    {
        return $this->formatBirthdayField($data);
    }
    
    /**
     * Proper way to format birthday in model hooks
     */
    private function formatBirthdayField(array $data)
    {
        // Check if birthday needs formatting
        if (isset($data['data']['birthday'])) {
            $birthday = $data['data']['birthday'];
            
            // If it's in month/day format from form
            if (preg_match('/^(\d{1,2})\/(\d{1,2})$/', $birthday, $matches)) {
                $month = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                $day = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
                $data['data']['birthday'] = $month . '-' . $day;
            }
            // If it's already in MM-DD format, leave it
        }
        
        return $data;
    }
    
    /**
     * Get all characters with optional filtering
     */
    public function getAllCharacters($filter = null, $search = null)
    {
        $builder = $this->builder();
        
        if (!empty($search)) {
            $builder->groupStart()
                   ->like('name', $search)
                   ->orLike('japanese_name', $search)
                   ->orLike('dormitory', $search)
                   ->orLike('magic_type', $search)
                   ->orLike('personality', $search)
                   ->groupEnd();
        }
        
        if (!empty($filter)) {
            $builder->where('role', $filter);
        }
        
        return $builder->orderBy('name', 'ASC')->get()->getResultArray();
    }
}