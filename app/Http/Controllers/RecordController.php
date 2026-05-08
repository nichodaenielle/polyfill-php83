<?php

namespace App\Http\Controllers;

use App\Models\Record;
use App\Traits\LogsAudit;
use App\Traits\AppliesTenantTimezone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecordController extends Controller
{
    use LogsAudit, AppliesTenantTimezone;

    public function index(Request $request)
    {
        $this->applyTenantTimezone();
        $tenantId = Auth::user()->tenant_id;
        $perPage  = in_array((int)$request->per_page, [10, 20, 50, 100]) ? (int)$request->per_page : 20;

        $query = Record::where('tenant_id', $tenantId);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('type', 'like', '%' . $search . '%')
                  ->orWhere('qr_code', 'like', '%' . $search . '%')
                  ->orWhere('barcode', 'like', '%' . $search . '%');
            });
        }

        $records = $query->with(['fieldValues.dynamicField'])->orderByDesc('created_at')->paginate($perPage)->withQueryString();
        $tableSlug     = 'records';
        $categories    = ['student', 'staff', 'general'];
        $dynamicFields = \App\Models\DynamicField::where('tenant_id', $tenantId)
            ->where('active', true)->whereIn('category', $categories)
            ->orderBy('sort_order')->get();

        return view('records', compact('records', 'perPage', 'tableSlug', 'categories', 'dynamicFields'));
    }

    public function create()
    {
        return view('records.create');
    }

    public function store(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;

        $request->validate([
            'type'           => 'required|in:student,staff,general',
            'name'           => 'required|string|max:255',
            'email'          => 'nullable|email|max:255',
            'phone'          => 'nullable|string|max:20',
            'id_number'      => ['nullable', 'string', 'max:255', 'regex:/^[A-Za-z0-9\-_]+$/',
                                 \Illuminate\Validation\Rule::unique('records', 'qr_code')->where('tenant_id', $tenantId)],
            'notes'          => 'nullable|string',
            'dynamic_fields' => 'nullable|array',
        ]);

        $idNumber = $request->id_number;

        $recordData = [
            'tenant_id' => $tenantId,
            'type'      => $request->type,
            'name'      => $request->name,
            'qr_code'   => $idNumber,
            'barcode'   => $idNumber,
            'data'      => [
                'email'      => $request->email,
                'phone'      => $request->phone,
                'notes'      => $request->notes,
                'created_by' => Auth::user()->name,
            ],
        ];

        try {
            $record = Record::create($recordData);

            if ($request->dynamic_fields) {
                foreach ($request->dynamic_fields as $fieldName => $fieldValue) {
                    $dynamicField = \App\Models\DynamicField::where('tenant_id', Auth::user()->tenant_id)
                        ->where('name', $fieldName)
                        ->first();

                    if ($dynamicField) {
                        $value = $fieldValue;
                        
                        // Handle file upload
                        if ($dynamicField->type === 'file' && $request->hasFile("dynamic_fields.{$fieldName}")) {
                            $file = $request->file("dynamic_fields.{$fieldName}");
                            
                            // Validate file is an actual image/document
                            $request->validate([
                                "dynamic_fields.{$fieldName}" => 'file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx',
                            ]);
                            
                            $path = $file->store("records/{$record->id}", 'public');
                            $value = $path;
                        }
                        
                        \App\Models\RecordFieldValue::create([
                            'record_id'        => $record->id,
                            'dynamic_field_id' => $dynamicField->id,
                            'value'            => is_array($value) ? json_encode($value) : $value,
                        ]);
                    }
                }
            }

            $this->logAudit('create', 'records', $record->id, null, $record->toArray());

            return redirect()->route('records.show', $record->id)->with('success', 'Record created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to create record: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Record $record)
    {
        if ($record->tenant_id !== Auth::user()->tenant_id) {
            abort(403);
        }

        $auditLogs = \App\Models\AuditLog::with('user')
            ->where('tenant_id', Auth::user()->tenant_id)
            ->where('table_name', 'records')
            ->where('record_id', $record->id)
            ->orderByDesc('created_at')
            ->get();

        return view('records.show', compact('record', 'auditLogs'));
    }

    public function edit(Record $record)
    {
        if ($record->tenant_id !== Auth::user()->tenant_id) {
            abort(403);
        }

        $existingFieldValues = \App\Models\RecordFieldValue::with('dynamicField')
            ->where('record_id', $record->id)
            ->get()
            ->filter(fn($v) => $v->dynamicField !== null)
            ->mapWithKeys(fn($v) => [$v->dynamicField->name => $v->value])
            ->toArray();

        return view('records.edit', compact('record', 'existingFieldValues'));
    }

    public function update(Request $request, Record $record)
    {
        if ($record->tenant_id !== Auth::user()->tenant_id) {
            abort(403);
        }

        $request->validate([
            'type'           => 'required|in:student,staff,general',
            'name'           => 'required|string|max:255',
            'email'          => 'nullable|email|max:255',
            'phone'          => 'nullable|string|max:20',
            'id_number'      => ['nullable', 'string', 'max:255', 'regex:/^[A-Za-z0-9\-_]+$/',
                                 \Illuminate\Validation\Rule::unique('records', 'qr_code')->where('tenant_id', Auth::user()->tenant_id)->ignore($record->id)],
            'notes'          => 'nullable|string',
            'dynamic_fields' => 'nullable|array',
        ]);

        try {
            $oldSnapshot = $this->getRecordSnapshot($record);
            $idNumber    = $request->id_number;

            $record->update([
                'type'    => $request->type,
                'name'    => $request->name,
                'qr_code' => $idNumber,
                'barcode' => $idNumber,
                'data'    => [
                    'email'      => $request->email,
                    'phone'      => $request->phone,
                    'notes'      => $request->notes,
                    'updated_by' => Auth::user()->name,
                ],
            ]);

            \App\Models\RecordFieldValue::where('record_id', $record->id)->delete();

            if ($request->dynamic_fields) {
                foreach ($request->dynamic_fields as $fieldName => $fieldValue) {
                    $dynamicField = \App\Models\DynamicField::where('tenant_id', Auth::user()->tenant_id)
                        ->where('name', $fieldName)
                        ->first();

                    if ($dynamicField) {
                        $value = $fieldValue;
                        
                        // Handle file upload
                        if ($dynamicField->type === 'file' && $request->hasFile("dynamic_fields.{$fieldName}")) {
                            $file = $request->file("dynamic_fields.{$fieldName}");
                            
                            // Validate file
                            $request->validate([
                                "dynamic_fields.{$fieldName}" => 'file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx',
                            ]);
                            
                            $path = $file->store("records/{$record->id}", 'public');
                            $value = $path;
                        }
                        
                        \App\Models\RecordFieldValue::create([
                            'record_id'        => $record->id,
                            'dynamic_field_id' => $dynamicField->id,
                            'value'            => is_array($value) ? json_encode($value) : $value,
                        ]);
                    }
                }
            }

            $newSnapshot = $this->getRecordSnapshot($record->fresh());
            $this->logAudit('update', 'records', $record->id, $oldSnapshot, $newSnapshot);

            return redirect()->route('records.show', $record->id)->with('success', 'Record updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update record: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Record $record)
    {
        if ($record->tenant_id !== Auth::user()->tenant_id) {
            abort(403);
        }

        try {
            $oldValues = $record->toArray();
            $record->delete();

            $this->logAudit('delete', 'records', $record->id, $oldValues, null);

            return redirect()->route('records.index')->with('success', 'Record deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete record: ' . $e->getMessage());
        }
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer',
        ]);

        $tenantId = Auth::user()->tenant_id;
        $ids = $request->ids;

        try {
            $records = Record::where('tenant_id', $tenantId)
                ->whereIn('id', $ids)
                ->get();

            $count = 0;
            foreach ($records as $record) {
                $oldValues = $record->toArray();
                $record->delete();
                $this->logAudit('delete', 'records', $record->id, $oldValues, null);
                $count++;
            }

            return redirect()->route('records.index')->with('success', "Deleted {$count} record(s) successfully.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete records: ' . $e->getMessage());
        }
    }

    public function bulkExport(Request $request)
    {
        $request->validate([
            'ids' => 'required|string',
        ]);

        $tenantId = Auth::user()->tenant_id;
        $ids = explode(',', $request->ids);

        $records = Record::where('tenant_id', $tenantId)
            ->whereIn('id', $ids)
            ->with(['fieldValues.dynamicField'])
            ->get();

        $filename = 'records_export_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($records) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Name', 'Type', 'ID Number', 'Email', 'Phone', 'Created']);

            foreach ($records as $record) {
                $data = is_array($record->data) ? $record->data : (json_decode($record->data, true) ?? []);
                fputcsv($file, [
                    $record->id,
                    $record->name,
                    $record->type,
                    $record->qr_code,
                    $data['email'] ?? '',
                    $data['phone'] ?? '',
                    $record->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function getRecordSnapshot(Record $record): array
    {
        $data     = is_array($record->data) ? $record->data : (json_decode($record->data, true) ?? []);
        $snapshot = [
            'name'      => $record->name,
            'type'      => $record->type,
            'id_number' => $record->qr_code,
            'email'     => $data['email'] ?? null,
            'phone'     => $data['phone'] ?? null,
            'notes'     => $data['notes'] ?? null,
        ];

        $fieldValues = \App\Models\RecordFieldValue::with('dynamicField')
            ->where('record_id', $record->id)
            ->get()
            ->filter(fn($v) => $v->dynamicField !== null);

        foreach ($fieldValues as $fv) {
            $snapshot['field:' . $fv->dynamicField->label] = $fv->value;
        }

        return $snapshot;
    }
}
