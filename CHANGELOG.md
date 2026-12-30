## Version 2.30.0

Compatibility: requires minimum Kimai 2.63.0

- Drop PHP 8.2 support in CI
- Added tests and run them in CI
- Added functional tests for all controller routes

## Version 2.29.0

Compatibility: requires minimum Kimai 2.63.0

- Initialize custom-field definitions when loading or creating:
  - Customers
  - Projects
  - Activities

- Prevent that imported custom-fields are invisible by default: now they use the configured visibility.
- All touched objects have the full-set of configured custom-fields.  

## Version 2.28.0

Compatibility: requires minimum Kimai 2.63.0

- Support new `Customer` fields `invoice_email` and `language`

## Version 2.27.0

Compatibility: requires minimum Kimai 2.41.0

- Fix user were not properly validated in timesheet import

## Version 2.26.0

Compatibility: requires minimum Kimai 2.41.0

- Better customer CSV example
- Removed customer and project JSON examples

## Version 2.25.0

Compatibility: requires minimum Kimai 2.41.0

- Show better validation messages

## Version 2.24.0

Compatibility: requires minimum Kimai 2.41.0

- Support for the new structured customer address and more field variations in customer importer: 
  ```
  'budget_type', 'time_budget',
  'customer_number', 'number',
  'address_line1', 'address_line2', 'address_line3', 'postcode', 'city',
  'buyerreference', 'buyer_reference',
  ```
- Fix Kimai 1 importer:
    - broken global activity imports
    - invalid URLs in customer homepage
- Use the core validations on all import objects before persisting them
    - Removed preview mode
    - Show errors on their respective fields

## Version 2.23.0

Compatibility: requires minimum Kimai 2.36.0

- Normalize tags during timesheet import
- Fix importer command

## Version 2.22.1

Compatibility: requires minimum Kimai 2.36.0

- Better theme support with Kimai 2.49
- Fix deprecations

## Version 2.22.0

Compatibility: requires minimum Kimai 2.36.0

- Skip unsupported array values during project/customer JSON import 

## Version 2.21.0

Compatibility: requires minimum Kimai 2.36.0

- Show correct filesize and row limitation in help label and error message 

## Version 2.20.0

Compatibility: requires minimum Kimai 2.36.0

- Switch default separator to comma `,`
- Support `e-mail` in addition to `email` as column name
- Use `User` column for `User identifier`
- Use `Username` and `Name` columns for `User alias`
- Fix an invalid reported plugin version
- Support `break` column

## Version 2.19.0

Compatibility: requires minimum Kimai 2.35.0

- Support custom-field import for timesheets
- Identify existing projects and customers by name and update instead of creating duplicates
- Only try to match custom-field if the column name wasn't matched before

## Version 2.18.0

Compatibility: requires minimum Kimai 2.21.0

- Support: Project number via `projectnumber` for Project importer
- Support: Customer number via `customernumber` for Customer importer (also possible via `account`)

## Version 2.17.0

Compatibility: requires minimum Kimai 2.21.0

- Fixed: missing `duration` caused 0 duration
- Fixed: missing `duration` caused "undefined index"
- Fixed: missing `description` caused "undefined index"

## Version 2.16.0

Compatibility: requires minimum Kimai 2.21.0

- Removed "end date" from project import example
- PHPStan v2 with strict and deprecation rules

## Version 2.15.0

Compatibility: requires minimum Kimai 2.21.0

- Activate PHPStan bleeding edge rules
- Internal refactoring (use attributes for importer service injection)
- Use new repository and query methods

## Version 2.14.0

Compatibility: requires minimum Kimai 2.17.0

- Make it simpler to increase max row and file size
- Allow 4MB upload file size and 5000 rows per file
- Deactivate timesheet validators during Kimai1 import: TimesheetLockdown, TimesheetLongRunning, TimesheetZeroDuration

## Version 2.13.0

Compatibility: requires minimum Kimai 2.17.0

- Support importing seconds
- Fixed Clockify duration import rounding issue (see [#4838](https://github.com/kimai/kimai/issues/4838))
- Added quick links from Customer and Project listing

## Version 2.12.0

Compatibility: requires minimum Kimai 2.11.0

- Added toggl timesheet importer
- Format certain values in preview
- Fixed user column name detection in timesheet import
- Removed support for translated column headers (caused too many problems)

## Version 2.11.0

Compatibility: requires minimum Kimai 2.11.0

- Validate Hourly/Internal/Fixed rate
- Translate detected column headers (removed in 2.12)

## Version 2.10.0

Compatibility: requires minimum Kimai 2.11.0

- Simplify timesheet example data to prevent confusion
- Fix Doctrine deprecations

## Version 2.9.0

Compatibility: requires minimum Kimai 2.5.0

- Fixed: timesheet importer created project multiple times (if it existed under the same name multiple times) - see #11
- Change: import route annotation from correct namespace

## Version 2.8.0

Compatibility: requires minimum Kimai 2.5.0

- Added: new created users during import require to change password
- Changed: Improved error message upon wrong mimetype

## Version 2.7.0

Compatibility: requires minimum Kimai 2.5.0

- Changed: moved some translations to core, allowing more languages
- Fixed: column "Rate" is not required for timesheets

## Version 2.6.0

Compatibility: requires minimum Kimai 2.4.0

- Added: support Kimai Export CSV for import
- Added: logging for simpler debugging
- Changed: improved importing visible flags for customers and projects
- Changed: improve user mapping (and support setting the Alias during import)

## Version 2.5.1

Compatibility: requires minimum Kimai 2.1.0

- Fixed: column "Billable" is not correctly imported

## Version 2.5.0

Compatibility: requires minimum Kimai 2.1.0

- Changed: use annotation type for routes

## Version 2.4.0

Compatibility: requires minimum Kimai 2.0.30

- Added: skip some validations during timesheet import

## Version 2.3.0

Compatibility: requires minimum Kimai 2.0.9

- Added: support for meta-fields via column "meta.XXX" for customers
- Added: support for meta-fields via column "meta.XXX" for projects
- Added: support for column "name" for customer
- Added: support for column "name" for project
- Added: importer highlights invalid column mapping
- Removed: "(plugin)" from permission header

## Version 2.2.3

Compatibility: requires minimum Kimai 2.0.9

- Fixed: System-Menu is not highlighted on tabs

## Version 2.2.2

Compatibility: requires minimum Kimai 2.0.9

- Added: hint for Clockify imports, that rate configurations are not imported
- Added: deactivate certain validation rules in "Import from Kimai v1" command
- Removed: use `Import` validator group

## Version 2.2.1

Compatibility: requires minimum Kimai 2.0.9 

- Fixed: detect invalid encoding for fields Activity, Project, Description
- Added: better preview and import result status

## Version 2.2.0

Compatibility: requires minimum Kimai 2.0.9 

Better use with Kimai 2.0.15 to utilize new `Import` validator group.

- Added: command option `skip-teams` to prevent team sync
- Added: command option `check-already-imported` to prevent duplicate database entries
- Fixed: `string` vs `int` comparison 
- Fixed: `isset` vs `array_key_exists`
- Fixed: `is_int` vs `is_numeric`

## Version 2.1.6

Compatibility: requires minimum Kimai 2.0.9

- Fixed: prevent error if tag name exceeds 500 character

## Version 2.1.5

Compatibility: requires minimum Kimai 2.0.9

- Fixed: duration parsing

## Version 2.1.4

Compatibility: requires minimum Kimai 2.0.9

- Added: identify auto-deactivation during batch imports

## Version 2.1.3

Compatible with Kimai 2.0

- Fixed: deactivate listener for import, reducing extra DB queries (now 1k imported rows = ~7k queries, instead of 22k before)
- Fixed: improved boolean parsing
  - strings `yes`, `true`, `1` = true
  - everything else (e.g. `no`, `false`, `0`, empty string) = false

## Version 2.1.2

Compatible with Kimai 2.0

- Fixed: catch any Exception during CSV import

## Version 2.1.1

Compatible with Kimai 2.0

- Fixed: use UserService to create new user with default settings

## Version 2.1.0

Compatible with Kimai 2.0

- Added: new tabs for different importer
- Added: support creating user during import
- Added: new importer for Clockify migrations
- Added: option to choose between global and project-specific activities
- Fixed: Highlight errors

## Version 2.0.2

Compatible with Kimai 2.0

- Fixed: proper error handling for invalid date-times
- Fixed: proper error handling for unknown users

## Version 2.0.1

Compatible with Kimai 2.0

- Fixed: fixed import form validation
- Fixed: replaced "Sensio-FrameworkExtraBundle" with Symfony attribute

## Version 2.0

Compatible with Kimai 2.0

- Fixed: compatibility with 2.0
- Added: moved Kimai 1 import command from core to plugin 

## Version 1.2

Compatible with Kimai 1.22.0

- Fixed: import of float values for "rate", "hourly rate", "fixed rate" and "internal rate"

## Version 1.0

Compatible with Kimai 1.21.0

- Initial version with support for:
  - Customer
  - Project
