# AI Coding Guidelines for Student Portal Signup Module

## Architecture Overview
This is a PHP-based student application signup system running on XAMPP, part of a larger portal at `c:\xampp\htdocs\portal\`. The signup module handles course selection, department fetching, and payment processing.

### Key Components
- **apply.php**: Entry point, sets session user ID from `$_SESSION['CAND_ROWID']`
- **fetchDept.php**: AJAX endpoint to fetch programs/departments via POST `prog` parameter, returns HTML table rows
- **courses.php**: Static HTML template for course selection UI
- **payment.php**: Static HTML template for payment UI

### Data Flow
1. User selects program type → POST to `fetchDept.php` → Returns program options with apply buttons
2. Apply button submits to `transaction_slip.php` (external) with `programmeid`
3. Payment flow handled separately

### Database Integration
- Uses PDO via `../stud/includes/db_connect.php`
- Key tables: `tblprogramme`, `tbldepartment`, `tblappform_settings`
- Queries join on `programmeid`, `departmentid`

## Development Workflow
- **Environment**: XAMPP (Apache + MySQL + PHP)
- **Running**: Access via `http://localhost/portal/signup/`
- **Debugging**: Use `var_dump()` or `echo` for output; check Apache error logs
- **No build system**: Direct PHP execution, no compilation

## Code Patterns
- **Includes**: `require_once('../stud/includes/db_connect.php')` for DB connection
- **Sessions**: User ID from `$_SESSION['CAND_ROWID']` (fallback 1001)
- **SQL**: Direct PDO prepared statements, e.g., `SELECT ... FROM tblprogramme p JOIN tbldepartment d ON p.departmentid = d.departmentid`
- **Output**: Mix of PHP logic and HTML strings, Bootstrap classes (`card`, `btn btn-primary`)
- **AJAX**: `fetchDept.php` expects POST `prog`, outputs HTML table rows or "No record found"

## Conventions
- Table prefixes: `tbl` (e.g., `tblprogramme`)
- Column naming: camelCase with IDs (e.g., `programmeid`, `departmentid`)
- File structure: Flat in signup folder, references parent `../stud/`
- UI: Bootstrap 4/5 classes, responsive (`col-md-6 col-12`)

## Examples
- Fetch programs: `$stmt->execute([':program_type' => $id ?? 5]);`
- HTML output: `$table .= "<tr><td>{$row['program']}</td>...</tr>";`
- Form submission: `<form method='POST' action='transaction_slip.php'>`

Reference files: [fetchDept.php](fetchDept.php) for DB queries, [courses.php](courses.php) for UI templates.