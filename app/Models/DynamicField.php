<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DynamicField extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'name',
        'label',
        'type',
        'options',
        'required',
        'category',
        'sort_order',
        'active',
        'validation_rules',
        'placeholder',
        'help_text',
    ];

    protected $casts = [
        'options' => 'array',
        'validation_rules' => 'array',
        'required' => 'boolean',
        'active' => 'boolean',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function fieldValues()
    {
        return $this->hasMany(RecordFieldValue::class);
    }

    public function getValidationRulesArray()
    {
        $rules = [];
        
        if ($this->required) {
            $rules[] = 'required';
        } else {
            $rules[] = 'nullable';
        }

        switch ($this->type) {
            case 'email':
                $rules[] = 'email';
                break;
            case 'number':
                $rules[] = 'numeric';
                break;
            case 'date':
                $rules[] = 'date';
                break;
            case 'file':
                $rules[] = 'file';
                $rules[] = 'max:10240'; // 10MB max
                break;
        }

        // Add custom validation rules
        if ($this->validation_rules) {
            $rules = array_merge($rules, $this->validation_rules);
        }

        return $rules;
    }

    public function getHtmlInput($name = null, $value = null, $attributes = [])
    {
        $inputName = $name ?? $this->name;
        $inputId = str_replace(['[', ']'], ['_', ''], $inputName);
        
        $baseAttributes = [
            'id' => $inputId,
            'name' => $inputName,
            'placeholder' => $this->placeholder,
            'class' => 'form-input'
        ];
        
        $attributes = array_merge($baseAttributes, $attributes);
        
        if ($this->required) {
            $attributes['required'] = 'required';
        }

        switch ($this->type) {
            case 'text':
            case 'email':
            case 'number':
            case 'date':
                return $this->buildInput($this->type, $attributes, $value);
                
            case 'textarea':
                return $this->buildTextarea($attributes, $value);
                
            case 'select':
                return $this->buildSelect($attributes, $value);
                
            case 'checkbox':
                return $this->buildCheckbox($attributes, $value);
                
            case 'file':
                return $this->buildFileInput($attributes);
                
            default:
                return $this->buildInput('text', $attributes, $value);
        }
    }

    private function buildInput($type, $attributes, $value)
    {
        $attributes['type'] = $type;
        if ($value !== null) {
            $attributes['value'] = $value;
        }
        
        return $this->buildTag('input', $attributes);
    }

    private function buildTextarea($attributes, $value)
    {
        unset($attributes['type']);
        $content = htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
        
        return $this->buildTag('textarea', $attributes, $content);
    }

    private function buildSelect($attributes, $value)
    {
        unset($attributes['type']);
        
        $options = '';
        if ($this->options) {
            foreach ($this->options as $optionValue => $optionLabel) {
                if (is_numeric($optionValue)) {
                    $optionValue = $optionLabel;
                }
                
                $selected = ($optionValue == $value) ? 'selected' : '';
                $escapedValue = htmlspecialchars($optionValue, ENT_QUOTES, 'UTF-8');
                $escapedLabel = htmlspecialchars($optionLabel, ENT_QUOTES, 'UTF-8');
                $options .= "<option value=\"{$escapedValue}\" {$selected}>{$escapedLabel}</option>";
            }
        }
        
        return "<select {$this->buildAttributes($attributes)}>{$options}</select>";
    }

    private function buildCheckbox($attributes, $value)
    {
        $attributes['type'] = 'checkbox';
        $attributes['value'] = '1';
        
        if ($value) {
            $attributes['checked'] = 'checked';
        }
        
        return $this->buildInput('checkbox', $attributes, $value);
    }

    private function buildFileInput($attributes)
    {
        unset($attributes['type']);
        $attributes['type'] = 'file';
        
        return $this->buildInput('file', $attributes);
    }

    private function buildTag($tag, $attributes, $content = '')
    {
        return "<{$tag} {$this->buildAttributes($attributes)}>{$content}</{$tag}>";
    }

    private function buildAttributes($attributes)
    {
        $html = '';
        foreach ($attributes as $key => $value) {
            $escapedKey = htmlspecialchars($key, ENT_QUOTES, 'UTF-8');
            $escapedValue = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
            $html .= "{$escapedKey}=\"{$escapedValue}\" ";
        }
        return rtrim($html);
    }

    public function scopeForTenant($query, $tenantId)
    {
        return $query->where('tenant_id', $tenantId);
    }

    public function scopeForCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
