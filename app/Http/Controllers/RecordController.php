<?php

namespace App\Http\Controllers;

use App\Models\Record;
use App\Traits\LogsAudit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecordController extends Controller
{
    use LogsAudit;
    public function index(Request $request)
    {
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
        $tableSlug  = 'records';
        $categories = ['student', 'staff', 'general'];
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
            'type'           => 'required|string|max:50',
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
                        \App\Models\RecordFieldValue::create([
                            'record_id'        => $record->id,
                            'dynamic_field_id' => $dynamicField->id,
                            'value'            => is_array($fieldValue) ? json_encode($fieldValue) : $fieldValue,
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

        // Load existing dynamic field values keyed by field name for the view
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
            'type'           => 'required|string|max:50',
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

            $recordData = [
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
            ];

            $record->update($recordData);

            // Replace all dynamic field values
            \App\Models\RecordFieldValue::where('record_id', $record->id)->delete();

            if ($request->dynamic_fields) {
                foreach ($request->dynamic_fields as $fieldName => $fieldValue) {
                    $dynamicField = \App\Models\DynamicField::where('tenant_id', Auth::user()->tenant_id)
                        ->where('name', $fieldName)
                        ->first();

                    if ($dynamicField) {
                        \App\Models\RecordFieldValue::create([
                            'record_id'        => $record->id,
                            'dynamic_field_id' => $dynamicField->id,
                            'value'            => is_array($fieldValue) ? json_encode($fieldValue) : $fieldValue,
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

    private function getRecordSnapshot(Record $record): array
    {
        $data = is_array($record->data) ? $record->data : (json_decode($record->data, true) ?? []);
        $snapshot = [
            'name'     => $record->name,
            'type'     => $record->type,
            'id_number'=> $record->qr_code,
            'email'    => $data['email'] ?? null,
            'phone'    => $data['phone'] ?? null,
            'notes'    => $data['notes'] ?? null,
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
