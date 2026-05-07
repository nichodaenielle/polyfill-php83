# RECAP — Superadmin Enhancement Plan

## Status Legend
- [ ] Not started
- [~] In progress
- [x] Done

---

## Overview

Bring all superadmin pages up to parity with the admin/app layout:
- Match the compact, modern sidebar style from `layouts/app.blade.php`
- Replace `prompt()` reject dialogs with the proper modal system
- Add avatar support in the header
- Add mobile responsiveness
- Improve dashboard compactness and information density
- Improve tenants index with better action grouping
- Improve tenant edit with cleaner layout
- Add `data-confirm` pattern to destructive forms (consistent with app.blade.php)
- Add `@stack('scripts')` and `@stack('select2')` for extensibility
- Add `warning` toast support
- Add `data-warning` flash handler

---

## Gap Analysis: superadmin.blade.php vs app.blade.php

| Feature | app.blade.php | superadmin.blade.php | Action |
|---------|--------------|---------------------|--------|
| Sidebar width | 240px | 260px | Normalize to 240px |
| Sidebar nav link style | compact 6px/10px padding, 0.8rem font | 12px/20px padding, 0.875rem font | Match app style |
| Nav active state | left border accent + subtle bg | gradient bg | Match app style |
| Nav icon size | 16px | 18px | Normalize |
| Sidebar footer with user info | ✅ | ❌ | Add |
| Avatar in header | ✅ `<x-avatar>` | ❌ plain text | Add |
| Mobile menu toggle | ✅ | ❌ | Add |
| Mobile responsive | ✅ | ❌ | Add |
| Toast `warning` type | ✅ | ❌ | Add |
| `data-warning` flash | ✅ | ❌ | Add |
| `data-confirm` on forms | ✅ | ❌ (uses `data-delete` only) | Add |
| Reject via modal | ❌ uses `prompt()` | ❌ uses `prompt()` | Fix both |
| `@stack('select2')` | ✅ | ❌ | Add |
| Stat card hover lift | ✅ | ❌ | Add |
| Card hover shadow | ✅ | ❌ | Add |
| Impersonating bar | inline in main | inline in main | Keep, style match |
| `data-warning` session flash | ✅ | ❌ | Add |
| Pending approval alert banner | ❌ | ✅ in dashboard | Keep |
| Reject reason modal | ❌ uses prompt() | ❌ uses prompt() | Replace with inline modal |

---

## Files to Modify

| File | Changes |
|------|---------|
| `resources/views/layouts/superadmin.blade.php` | Full style + JS overhaul |
| `resources/views/superadmin/dashboard.blade.php` | Compact stats, reject via modal |
| `resources/views/superadmin/approvals.blade.php` | Reject via modal, style polish |
| `resources/views/superadmin/tenants/index.blade.php` | Reject via modal, action grouping |
| `resources/views/superadmin/tenants/create.blade.php` | Style polish, consistent form layout |
| `resources/views/superadmin/tenants/edit.blade.php` | Style polish, reject via modal |

---

## Key Design Decisions

### Reject Modal (replaces `prompt()`)
All reject flows use a shared inline modal with a textarea for the reason.
The modal submits the hidden form. No JS `prompt()` anywhere.

```html
<!-- Reject reason modal (in layout) -->
<div class="modal-overlay" id="rejectModal">
  <div class="modal">
    <div class="modal-header">
      <h2 class="modal-title">Reject Registration</h2>
      <button class="modal-close" id="rejectModalClose">✕</button>
    </div>
    <div class="modal-body">
      <p style="margin-bottom:12px;color:var(--text-secondary);">
        Provide a reason for rejection (optional). This will be emailed to the registrant.
      </p>
      <textarea id="rejectReasonInput" class="form-input" rows="3"
        placeholder="e.g. Incomplete information, duplicate registration..."></textarea>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" id="rejectModalCancel">Cancel</button>
      <button class="btn btn-danger" id="rejectModalConfirm">Reject</button>
    </div>
  </div>
</div>
```

JS:
```javascript
let pendingRejectForm = null;
function openRejectModal(formId) {
    pendingRejectForm = document.getElementById(formId);
    document.getElementById('rejectReasonInput').value = '';
    document.getElementById('rejectModal').classList.add('active');
}
document.getElementById('rejectModalConfirm').addEventListener('click', () => {
    if (!pendingRejectForm) return;
    pendingRejectForm.querySelector('[name=reason]').value =
        document.getElementById('rejectReasonInput').value;
    pendingRejectForm.submit();
});
```

### Sidebar Style
Match app.blade.php exactly:
- Width: 240px
- Nav link: `padding: 6px 10px`, `font-size: 0.8rem`, `margin: 1px 7px`, `border-radius: 6px`
- Active: `border-left: 2px solid var(--accent)`, `background: rgba(255,255,255,0.11)`
- Nav icon: 16px

### Stats Grid
Match app.blade.php stat cards with hover lift.

---

## Build Order

| Step | File | Status |
|------|------|--------|
| 1 | `layouts/superadmin.blade.php` — full overhaul | [x] |
| 2 | `superadmin/dashboard.blade.php` — compact + reject modal | [x] |
| 3 | `superadmin/approvals.blade.php` — reject modal | [x] |
| 4 | `superadmin/tenants/index.blade.php` — reject modal | [x] |
| 5 | `superadmin/tenants/create.blade.php` — style polish | [x] |
| 6 | `superadmin/tenants/edit.blade.php` — reject modal + polish | [x] |

---

*Last updated: auto-generated by Amazon Q*
*Project: RECAP — `c:\xampp\www\RECAP`*
