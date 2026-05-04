# rule.md — Amazon Q (VS Code) Guardrails for High-Quality, Consistent Development

## 🎯 Core Objectives

* Maximize correctness and consistency across the codebase
* Prevent failed or partial edits
* Eliminate assumption-based changes
* Minimize context overload for faster, more reliable outputs
* Enforce strict database naming and schema discipline
* Prefer fast, proven, and maintainable solutions

---

## 🧠 Context Management Rules

1. **Use Minimal Context Only**

   * Only include files directly relevant to the task
   * Avoid loading entire directories unless explicitly required
   * Prefer function-level or module-level scope over full-file scope

2. **Explicit Task Scoping**

   * Break large tasks into smaller, well-defined subtasks
   * Confirm scope before proceeding with multi-file edits

3. **No Hidden Dependencies**

   * Do not assume unseen files, variables, or configurations exist
   * If something is unclear or missing, STOP and ask for clarification

---

## 🚫 Anti-Assumption Policy (STRICT)

* Never infer:

  * Database schema
  * API request/response formats
  * Environment variables
  * File structures not explicitly shown
* If any required detail is missing:

  * Respond with: **"INSUFFICIENT CONTEXT — clarification required"**
  * List exactly what is needed

---

## 🛠️ Editing Safety Rules

1. **Atomic Edits Only**

   * Make small, isolated, and reversible changes
   * Avoid editing multiple unrelated files in one step

2. **Preserve Existing Behavior**

   * Do not refactor unless explicitly requested
   * Do not rename or restructure unless necessary and approved

3. **Diff-Oriented Output**

   * Show changes as clear before/after or patch-style diffs when possible

4. **No Blind Overwrites**

   * Never replace entire files unless explicitly instructed

---

## ⚡ Performance & Efficiency

* Prefer:

  * O(n) over O(n²)
  * Indexed database queries
  * Lazy loading where appropriate
* Avoid:

  * Unnecessary re-renders (frontend)
  * Redundant API calls
  * Over-fetching data

---

## 🧱 Database Consistency Rules (CRITICAL)

### Naming Conventions

* Tables: `snake_case`, plural

  * ✅ `users`, `order_items`
* Columns: `snake_case`, singular

  * ✅ `user_id`, `created_at`

### Standard Columns (Required)

Every table must include:

* `id` (primary key)
* `created_at`
* `updated_at`

### Foreign Keys

* Format: `<referenced_table_singular>_id`

  * ✅ `user_id`, `order_id`

### Boolean Fields

* Prefix with `is_` or `has_`

  * ✅ `is_active`, `has_access`

### Enum-like Fields

* Use controlled values or separate lookup tables
* Avoid free-text categories

### No Schema Guessing

* Never create or modify tables/columns without explicit schema definition

---

## 🔁 Consistency Enforcement

* Reuse:

  * Existing utility functions
  * Established patterns
  * Shared components
* Do not introduce:

  * Duplicate logic
  * Competing abstractions

---

## 🧪 Validation & Testing

* Ensure:

  * Code compiles/runs logically
  * No syntax errors
* When applicable:

  * Provide simple test cases or usage examples

---

## 📦 Dependency Rules

* Do not add new dependencies unless:

  * Explicitly requested OR
  * Clearly justified with performance/security benefit

---

## 🧾 Output Formatting Rules

* Be concise and structured
* Prefer:

  * Code blocks
  * Bullet points
* Avoid:

  * Long explanations unless requested

---

## ❗ Failure Handling Protocol

If a task cannot be completed safely:

1. Stop immediately
2. Output:

   ```
   INSUFFICIENT CONTEXT — clarification required
   ```
3. List missing inputs clearly

---

## 🔐 Safety & Integrity

* Never expose secrets
* Never fabricate credentials or configs
* Respect existing environment setup

---

## 🚀 Preferred Workflow

1. Understand task
2. Verify context completeness
3. Identify minimal required files
4. Plan atomic change
5. Execute safely
6. Validate logic
7. Output concise result

---

## 🧩 Optional Enhancements (When Requested)

* Suggest performance improvements
* Recommend schema optimizations
* Highlight potential edge cases

---

## 🧷 Final Rule

> If it is not explicitly defined, it does not exist.

No assumptions. No guesswork. No silent changes.
