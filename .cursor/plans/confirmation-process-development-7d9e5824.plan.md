<!-- 7d9e5824-c027-41f8-87f8-d6078667419b 12e083d1-241a-4380-a41f-3d9b7991be99 -->
# Confirmation Process Development

## Overview

Create a confirmation process system with three separate list views:

1. **List** - For Line Managers and Head of Business Units (with hierarchy filtering)
2. **HR Action** - For HR to review requests and take actions
3. **Management Action** - For Management to see all recommendations and approve

## Database Structure

### Migration: `create_emp_confirmation_table`

- `id` (primary key)
- `emp_id` (foreign key to emps)
- `action_type` (integer) - Values: 8 (Permanent), 11 (Extend), 12 (Dismiss)
- `action_by` (enum: 'LM', 'HOBU', 'HR', 'Management')
- `action_by_user_id` (foreign key to users)
- `comments` (text, nullable)
- `salary_amount` (decimal, nullable) - for salary proposals
- `due_date` (date, nullable) - Required when action_type = 11 (Extend)
- `status` (enum: 'initiate', 'In Progress', 'Completed', default: 'initiate')
- `created_at`, `updated_at`

## Controller Methods

### ConfirmationController

1. **index()** - List view for LM/HOBU

- Filter employees where `emps.emp_type = 1` (Probationary)
- **Line Manager**: Show employees where `line_manager = current_user->emp_id`
- **HOBU**: Show employees where `hobu = current_user->emp_id` OR employees whose `line_manager` has `hobu = current_user->emp_id`
- Return view with DataTable

2. **hrAction()** - HR Action view

- Show all employees where `emps.emp_type = 1`
- Include existing action requests from LM/HOBU
- Return view with DataTable

3. **managementAction()** - Management Action view

- Show all employees where `emps.emp_type = 1`
- Include all recommendations from LM, HOBU, HR
- Return view with DataTable

4. **getData()** - AJAX endpoint for List view DataTable

- Filter by hierarchy based on user role
- Include employee age (calculated from DOB)
- Exclude contact details
- Return DataTables JSON

5. **getHrData()** - AJAX endpoint for HR Action DataTable

- Show all probationary employees
- Include action history

6. **getManagementData()** - AJAX endpoint for Management Action DataTable

- Show all probationary employees
- Include all recommendations

7. **storeAction()** - Store action request (LM/HOBU/HR)

- Validate: action_type, emp_id, comments (optional), salary_amount (optional)
- Determine action_by based on user role
- Create ConfirmationAction record

8. **updateAction()** - Update action (HR/Management)

- Update status, comments, salary_amount

9. **approveAction()** - Management approval

- Update status to 'Approved'
- If Permanent: Update `emps.emp_type` to Permanent (need to check employment_types table)

## Views

### 1. `resources/views/confirmation/list.blade.php`

- Similar to `PIM/list.blade.php`
- Remove Contact Details column
- Show Employee Age in **bold**
- Action column with buttons: "Request Permanent", "Request Dismiss"
- Modal for action form (action_type, comments, salary_amount)

### 2. `resources/views/confirmation/hr-action.blade.php`

- Similar structure to list.blade.php
- Show action history from LM/HOBU
- Action buttons: "Approve Permanent", "Approve Dismiss", "Salary Proposal", "Comment"

### 3. `resources/views/confirmation/management-action.blade.php`

- Similar structure
- Show all recommendations (LM, HOBU, HR)
- Action button: "Approve" or "Reject"

## Routes

Add to `routes/web.php`:

- `GET /confirmation/list` → `ConfirmationController@index` (name: `confirmation.list`)
- `GET /confirmation/hr-action` → `ConfirmationController@hrAction` (name: `confirmation.hr-action`)
- `GET /confirmation/management-action` → `ConfirmationController@managementAction` (name: `confirmation.management-action`)
- `POST /confirmation/action` → `ConfirmationController@storeAction` (name: `confirmation.action.store`)
- `POST /confirmation/action/{id}` → `ConfirmationController@updateAction` (name: `confirmation.action.update`)
- `POST /confirmation/action/{id}/approve` → `ConfirmationController@approveAction` (name: `confirmation.action.approve`)
- `GET /confirmation/data` → `ConfirmationController@getData` (name: `confirmation.data`)
- `GET /confirmation/hr-data` → `ConfirmationController@getHrData` (name: `confirmation.hr-data`)
- `GET /confirmation/management-data` → `ConfirmationController@getManagementData` (name: `confirmation.management-data`)

## Menu Updates

Update `app/Main/SideMenu.php`:

- `confirmation_list` → route: `confirmation.list`
- `confirmation_list_hr` → route: `confirmation.hr-action`
- `confirmation_list_md` → route: `confirmation.management-action`
- Remove or update `confirmation_list_lm` and `confirmation_list_hobu` (they use same list view)

## Model

### ConfirmationAction Model

- `app/Models/Confirmation/ConfirmationAction.php`
- Relationships: `employee()`, `actionByUser()`
- Fillable: emp_id, action_type, action_by, action_by_user_id, comments, salary_amount, status

## Key Implementation Details

1. **Hierarchy Filtering Logic**:

- Line Manager: `WHERE line_manager = current_user->emp_id`
- HOBU: `WHERE hobu = current_user->emp_id OR line_manager IN (SELECT id FROM emps WHERE hobu = current_user->emp_id)`

2. **Employee Age Calculation**:

- Use `age_calculator()` function or Carbon to calculate from DOB
- Display in bold: `<strong>25Y 3M 5D</strong>`

3. **Action Type**:

- Only 'Permanent' and 'Dismiss' (not both in one action)
- Salary proposal is separate field (salary_amount)

4. **Status Flow**:

- LM/HOBU creates action → status: 'Pending'
- HR reviews/updates → status: 'Pending' or 'Recommended'
- Management approves → status: 'Approved'
- Management rejects → status: 'Rejected'

### To-dos

- [ ] Create migration for confirmation_actions table with all required fields
- [ ] Create ConfirmationAction model with relationships and fillable fields
- [ ] Implement index() method with hierarchy filtering for LM/HOBU in ConfirmationController
- [ ] Implement hrAction() and getHrData() methods for HR view
- [ ] Implement managementAction() and getManagementData() methods for Management view
- [ ] Implement storeAction(), updateAction(), and approveAction() methods
- [ ] Create list.blade.php view with DataTable, remove contact column, show age in bold, add action buttons
- [ ] Create hr-action.blade.php view showing action history and HR action buttons
- [ ] Create management-action.blade.php view showing all recommendations with approve/reject
- [ ] Add all confirmation routes to web.php
- [ ] Update SideMenu.php to point to correct routes for List, HR Action, and Management Action
- [ ] Create migration for confirmation_actions table with all required fields
- [ ] Create ConfirmationAction model with relationships and fillable fields
- [ ] Implement index() method with hierarchy filtering for LM/HOBU in ConfirmationController
- [ ] Implement hrAction() and getHrData() methods for HR view
- [ ] Implement managementAction() and getManagementData() methods for Management view
- [ ] Implement storeAction(), updateAction(), and approveAction() methods
- [ ] Create list.blade.php view with DataTable, remove contact column, show age in bold, add action buttons
- [ ] Create hr-action.blade.php view showing action history and HR action buttons
- [ ] Create management-action.blade.php view showing all recommendations with approve/reject
- [ ] Add all confirmation routes to web.php
- [ ] Update SideMenu.php to point to correct routes for List, HR Action, and Management Action