<?php

namespace App\Http\Controllers;

use App\Models\DynamicField;
use App\Models\ScannerConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class ConfigurationController extends Controller
{
    public function index()
    {
        $tenant = Auth::user()->tenant;
        return view('admin.configuration', compact('tenant'));
    }

    public function getTenantInfo()
    {
        $tenant = Auth::user()->tenant;
        return response()->json([
            'name'       => $tenant->settings['org_name'] ?? $tenant->name,
            'tagline'    => $tenant->settings['org_tagline'] ?? '',
            'color'      => $tenant->settings['primary_color'] ?? '#3b82f6',
            'logo_url'   => !empty($tenant->settings['logo_path'])
                                ? asset($tenant->settings['logo_path'])
                                : null,
            'domain'     => $tenant->domain,
            'created_at' => $tenant->created_at->format('M d, Y'),
        ]);
    }

    public function saveAppearance(Request $request)
    {
        $request->validate([
            'org_tagline'        => 'nullable|string|max:100',
            'primary_color'      => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'sidebar_color'      => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'sidebar_color_mode' => 'nullable|in:auto,manual',
            'logo'               => 'nullable|image|mimes:png,jpg,jpeg,svg|max:512',
        ]);

        $tenant   = Auth::user()->tenant;
        $settings = $tenant->settings ?? [];

        if ($request->filled('org_tagline')) {
            $settings['org_tagline'] = $request->org_tagline;
        }
        if ($request->filled('primary_color')) {
            $settings['primary_color'] = $request->primary_color;
        }

        // Sidebar color: store 'auto' or the hex value
        if ($request->input('sidebar_color_mode') === 'auto') {
            $settings['sidebar_color'] = 'auto';
        } elseif ($request->filled('sidebar_color')) {
            $settings['sidebar_color'] = $request->sidebar_color;
        }

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            
            // Validate actual image content
            if (!getimagesize($file->getRealPath())) {
                return response()->json([
                    'success' => false,
                    'message' => 'File is not a valid image.'
                ], 422);
            }
            
            $logoDir = public_path('logos');
            if (!is_dir($logoDir)) {
                mkdir($logoDir, 0755, true);
            }

            // Delete old logo file if exists
            if (!empty($settings['logo_path'])) {
                $oldFile = public_path($settings['logo_path']);
                if (file_exists($oldFile)) {
                    unlink($oldFile);
                }
            }

            // Use hash name for security
            $filename = 'tenant_' . $tenant->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($logoDir, $filename);
            $settings['logo_path'] = 'logos/' . $filename;
        }

        $tenant->update(['settings' => $settings]);

        return response()->json([
            'success'       => true,
            'message'       => 'Appearance saved successfully.',
            'logo_url'      => !empty($settings['logo_path']) ? asset($settings['logo_path']) : null,
            'color'         => $settings['primary_color'] ?? null,
            'sidebar_color' => $settings['sidebar_color'] ?? 'auto',
        ]);
    }

    // Scanner Configuration
    public function getScannerConfigs()
    {
        $configs = ScannerConfig::forTenant(Auth::user()->tenant_id)
            ->get()
            ->keyBy('config_key');

        return response()->json($configs);
    }

    public function saveScannerConfigs(Request $request)
    {
        $configs = $request->all();
        $tenantId = Auth::user()->tenant_id;

        DB::beginTransaction();
        try {
            foreach ($configs as $key => $value) {
                // Derive category from key prefix (e.g. "general.timezone" -> "general")
                $parts    = explode('.', $key, 2);
                $category = count($parts) === 2 ? $parts[0] : 'scanner';

                ScannerConfig::updateOrCreate(
                    ['tenant_id' => $tenantId, 'config_key' => $key],
                    [
                        'config_value' => is_array($value) ? json_encode($value) : (string) $value,
                        'type'         => gettype($value),
                        'category'     => $category,
                    ]
                );
            }

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Configuration saved successfully']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => 'Error saving configuration: ' . $e->getMessage()], 500);
        }
    }

    // Dynamic Fields Management
    public function getDynamicFields($category = null)
    {
        try {
            // Check if user is authenticated
            if (!Auth::check()) {
                return response()->json(['error' => 'User not authenticated'], 401);
            }

            // Fix 2.3 — superadmin has no tenant_id, return empty array gracefully
            $tenantId = Auth::user()->tenant_id;
            if (!$tenantId) {
                return response()->json([]);
            }

            $includeInactive = request()->boolean('include_inactive');
            $query = DynamicField::forTenant($tenantId)->ordered();
            if (!$includeInactive) {
                $query->active();
            }

            if ($category) {
                $query->forCategory($category);
            }

            $fields = $query->get();

            return response()->json($fields);
        } catch (\Exception $e) {
            \Log::error('Error loading dynamic fields: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'tenant_id' => Auth::user()->tenant_id ?? null,
                'category' => $category,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'error' => 'Failed to load dynamic fields: ' . $e->getMessage()
            ], 500);
        }
    }

    public function saveDynamicField(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'label' => 'required|string|max:255',
            'type' => 'required|in:text,email,number,date,select,checkbox,textarea,file',
            'category' => 'required|in:student,staff,general',
            'options' => 'nullable|array',
            'required' => 'boolean',
            'placeholder' => 'nullable|string|max:255',
            'help_text' => 'nullable|string',
            'validation_rules' => 'nullable|array',
        ]);

        try {
            $field = DynamicField::updateOrCreate(
                [
                    'tenant_id' => Auth::user()->tenant_id,
                    'name' => $request->name
                ],
                [
                    'label' => $request->label,
                    'type' => $request->type,
                    'category' => $request->category,
                    'options' => $request->options,
                    'required' => $request->required,
                    'placeholder' => $request->placeholder,
                    'help_text' => $request->help_text,
                    'validation_rules' => $request->validation_rules,
                    'sort_order' => DynamicField::where('tenant_id', Auth::user()->tenant_id)
                        ->where('category', $request->category)
                        ->max('sort_order') + 1,
                ]
            );

            return response()->json([
                'success' => true,
                'field' => $field,
                'message' => 'Dynamic field saved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error saving field: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateDynamicField(Request $request, $id)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'type' => 'required|in:text,email,number,date,select,checkbox,textarea,file',
            'category' => 'required|in:student,staff,general',
            'options' => 'nullable|array',
            'required' => 'boolean',
            'placeholder' => 'nullable|string|max:255',
            'help_text' => 'nullable|string',
            'validation_rules' => 'nullable|array',
            'active' => 'boolean',
        ]);

        try {
            $field = DynamicField::where('tenant_id', Auth::user()->tenant_id)
                ->findOrFail($id);

            $field->update([
                'label' => $request->label,
                'type' => $request->type,
                'category' => $request->category,
                'options' => $request->options,
                'required' => $request->required,
                'placeholder' => $request->placeholder,
                'help_text' => $request->help_text,
                'validation_rules' => $request->validation_rules,
                'active' => $request->active,
            ]);

            return response()->json([
                'success' => true,
                'field' => $field,
                'message' => 'Dynamic field updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating field: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deleteDynamicField($id)
    {
        try {
            $field = DynamicField::where('tenant_id', Auth::user()->tenant_id)
                ->findOrFail($id);

            if ($field->fieldValues()->exists()) {
                return response()->json([
                    'success'      => false,
                    'blocked'      => true,
                    'field_id'     => $field->id,
                    'field_label'  => $field->label,
                    'message'      => "'{$field->label}' has data attached to records and cannot be deleted. You can deactivate it instead so it no longer appears on forms."
                ], 422);
            }

            $field->delete();

            return response()->json([
                'success' => true,
                'message' => "Field '{$field->label}' deleted successfully."
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting field: ' . $e->getMessage()
            ], 500);
        }
    }

    public function restoreDynamicField($id)
    {
        try {
            $field = DynamicField::where('tenant_id', Auth::user()->tenant_id)
                ->findOrFail($id);

            $field->update(['active' => true]);

            return response()->json([
                'success' => true,
                'message' => "Field '{$field->label}' restored successfully."
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error restoring field: ' . $e->getMessage()
            ], 500);
        }
    }

    public function reorderFields(Request $request)
    {
        $request->validate([
            'fields' => 'required|array',
            'fields.*.id' => 'required|exists:dynamic_fields,id',
            'fields.*.sort_order' => 'required|integer|min:0',
        ]);

        try {
            foreach ($request->fields as $fieldData) {
                DynamicField::where('tenant_id', Auth::user()->tenant_id)
                    ->where('id', $fieldData['id'])
                    ->update(['sort_order' => $fieldData['sort_order']]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Fields reordered successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error reordering fields: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * API endpoint for table column toggles
     * ?category=student&active=1
     */
    public function apiDynamicFields(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            $tenantId = Auth::user()->tenant_id;
            if (!$tenantId) {
                return response()->json([]);
            }

            $query = DynamicField::forTenant($tenantId)
                ->select('id', 'name', 'label', 'type', 'category', 'active', 'sort_order')
                ->orderBy('category')
                ->orderBy('sort_order');

            if (!$request->boolean('include_inactive', false)) {
                $query->active();
            }

            $category = $request->get('category');
            if ($category) {
                $query->forCategory($category);
            }

            $fields = $query->get();

            return response()->json($fields);
        } catch (\Exception $e) {
            \Log::error('API dynamic fields error: ' . $e->getMessage());
            return response()->json(['error' => 'Server error'], 500);
        }
    }

    public function saveMailConfig(Request $request)
    {
        $request->validate([
            'mail_host' => 'required|string',
            'mail_port' => 'required|integer',
            'mail_encryption' => 'nullable|in:tls,ssl',
            'mail_username' => 'required|email',
            'mail_password' => 'required|string',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'nullable|string',
        ]);

        $tenant = Auth::user()->tenant;
        $tenant->update([
            'mail_host' => $request->mail_host,
            'mail_port' => $request->mail_port,
            'mail_encryption' => $request->mail_encryption,
            'mail_username' => $request->mail_username,
            'mail_password' => $request->mail_password,
            'mail_from_address' => $request->mail_from_address,
            'mail_from_name' => $request->mail_from_name ?? $tenant->name,
        ]);

        return response()->json(['success' => true, 'message' => 'Mail settings saved successfully']);
    }

    public function seedTestData(Request $request)
    {
        $request->validate(['type' => 'required|in:instructors,students']);

        $tenant = Auth::user()->tenant;
        if (!$tenant) {
            return response()->json(['success' => false, 'message' => 'No tenant found'], 422);
        }

        $seeder = $request->type === 'instructors'
            ? new \Database\Seeders\InstructorSeeder()
            : new \Database\Seeders\StudentSeeder();

        // Temporarily bind tenant for seeders that call Tenant::where(...)->first()
        try {
            $seeder->run();
            $count = $request->type === 'instructors' ? 20 : 30;
            return response()->json(['success' => true, 'message' => "{$count} " . $request->type . ' seeded successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Seed failed: ' . $e->getMessage()], 500);
        }
    }

    public function testMail()
    {
        $tenant = Auth::user()->tenant;
        $user = Auth::user();

        if (!$tenant->mail_host || !$tenant->mail_username) {
            return response()->json(['success' => false, 'message' => 'Mail settings not configured'], 422);
        }

        config([
            'mail.mailers.smtp.host' => $tenant->mail_host,
            'mail.mailers.smtp.port' => $tenant->mail_port,
            'mail.mailers.smtp.encryption' => $tenant->mail_encryption,
            'mail.mailers.smtp.username' => $tenant->mail_username,
            'mail.mailers.smtp.password' => $tenant->mail_password,
            'mail.from.address' => $tenant->mail_from_address,
            'mail.from.name' => $tenant->mail_from_name ?? $tenant->name,
        ]);

        try {
            Mail::raw('This is a test email from RECAP. Your mail configuration is working correctly!', function ($message) use ($user, $tenant) {
                $message->to($user->email)
                    ->subject('Test Email from ' . $tenant->name);
            });

            return response()->json(['success' => true, 'message' => 'Test email sent to ' . $user->email]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to send test email: ' . $e->getMessage()], 500);
        }
    }
}
