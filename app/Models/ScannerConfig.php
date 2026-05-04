<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ScannerConfig extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'config_key',
        'config_value',
        'type',
        'category',
        'description',
    ];

    protected $casts = [
        'config_value' => 'string',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function scopeForTenant($query, $tenantId)
    {
        return $query->where('tenant_id', $tenantId);
    }

    public function scopeForCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByKey($query, $key)
    {
        return $query->where('config_key', $key);
    }

    /**
     * Get configuration value with proper type casting
     */
    public function getTypedValue()
    {
        return match($this->type) {
            'boolean' => filter_var($this->config_value, FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $this->config_value,
            'float' => (float) $this->config_value,
            'json' => json_decode($this->config_value, true),
            'array' => explode(',', $this->config_value),
            default => $this->config_value,
        };
    }

    /**
     * Set configuration value with type casting
     */
    public function setTypedValue($value)
    {
        $this->config_value = match($this->type) {
            'boolean' => $value ? 'true' : 'false',
            'json' => json_encode($value),
            'array' => is_array($value) ? implode(',', $value) : $value,
            default => (string) $value,
        };
    }

    /**
     * Get default scanner configurations
     */
    public static function getDefaultConfigs()
    {
        return [
            'scanner.interval' => [
                'value' => '2',
                'type' => 'integer',
                'category' => 'scanner',
                'description' => 'Time between scan attempts in seconds'
            ],
            'scanner.auto_submit' => [
                'value' => 'true',
                'type' => 'boolean',
                'category' => 'scanner',
                'description' => 'Automatically submit after successful scan'
            ],
            'scanner.sound_feedback' => [
                'value' => 'true',
                'type' => 'boolean',
                'category' => 'scanner',
                'description' => 'Play sound on successful scan'
            ],
            'scanner.default_camera' => [
                'value' => 'back',
                'type' => 'string',
                'category' => 'scanner',
                'description' => 'Default camera to use for scanning'
            ],
            'scanner.timeout' => [
                'value' => '30',
                'type' => 'integer',
                'category' => 'scanner',
                'description' => 'Maximum time to wait for scan in seconds'
            ],
            'scanner.zoom_level' => [
                'value' => '1',
                'type' => 'integer',
                'category' => 'scanner',
                'description' => 'Camera zoom level (1-5)'
            ],
        ];
    }

    /**
     * Get tenant-specific configuration value with fallback to default
     */
    public static function getTenantConfig($tenantId, $key, $default = null)
    {
        $config = self::forTenant($tenantId)->byKey($key)->first();
        
        if ($config) {
            return $config->getTypedValue();
        }

        // Fallback to default configuration
        $defaults = self::getDefaultConfigs();
        if (isset($defaults[$key])) {
            $defaultConfig = $defaults[$key];
            return match($defaultConfig['type']) {
                'boolean' => filter_var($defaultConfig['value'], FILTER_VALIDATE_BOOLEAN),
                'integer' => (int) $defaultConfig['value'],
                'float' => (float) $defaultConfig['value'],
                'json' => json_decode($defaultConfig['value'], true),
                'array' => explode(',', $defaultConfig['value']),
                default => $defaultConfig['value'],
            };
        }

        return $default;
    }
}
