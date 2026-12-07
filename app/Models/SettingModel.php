<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table            = 'settings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $allowedFields = [
        'setting_key', 'setting_value', 'value_type', 'is_public'
    ];

    /**
     * Get a setting value by key
     */
    public function getValue(string $key, $default = null)
    {
        $setting = $this->where('setting_key', $key)->first();

        if (!$setting) {
            return $default;
        }

        return $this->castValue($setting['setting_value'], $setting['value_type']);
    }

    /**
     * Set a setting value
     */
    public function setValue(string $key, $value, string $type = 'string'): bool
    {
        $existing = $this->where('setting_key', $key)->first();

        if ($existing) {
            return $this->update($existing['id'], [
                'setting_value' => (string) $value,
                'value_type'    => $type
            ]);
        }

        return (bool) $this->insert([
            'setting_key'   => $key,
            'setting_value' => (string) $value,
            'value_type'    => $type,
            'is_public'     => 0
        ]);
    }

    /**
     * Get all settings as key-value array
     */
    public function getAllSettings(): array
    {
        $rows = $this->findAll();
        $settings = [];

        foreach ($rows as $row) {
            $settings[$row['setting_key']] = $this->castValue($row['setting_value'], $row['value_type']);
        }

        return $settings;
    }

    /**
     * Cast value based on type
     */
    protected function castValue($value, string $type)
    {
        switch ($type) {
            case 'integer':
                return (int) $value;
            case 'boolean':
                return (bool) $value;
            case 'json':
                return json_decode($value, true);
            default:
                return $value;
        }
    }
}
