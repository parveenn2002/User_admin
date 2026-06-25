# Employee Profile Management System – Project Flow

## Dashboard View

The Dashboard displays all employee profile details in a tabular format, including:

* Profile Picture
* Name
* Email
* Phone Number
* Hobbies
* Documents
* Status
* View Details
* Edit
* Delete
* Activity Logs

The dashboard also contains a Recent Activity section, which displays only the latest actions performed by administrators, such as profile creation, updates, or deletion.

## Add New Profile

When the administrator clicks the **Add New Profile** button:

1. A form is displayed.
2. The administrator enters employee details.
3. The profile is saved to the database.
4. An activity log entry is created showing:

   * Profile created
   * Admin who created the profile
   * Date and time of creation

## Edit Profile

When the administrator clicks the **Edit** button:

1. Existing profile information is loaded into the form.
2. The administrator updates the required fields.
3. Changes are saved to the database.
4. An activity log entry is generated containing:

   * Fields that were modified
   * Previous value and updated value
   * Name of the admin who made the changes
   * Date and time of the update

## View Profile Details

When the administrator clicks the **View (Eye Icon)**:

1. A detailed profile page is displayed.
2. All employee information is shown.
3. Activity logs related to that profile are displayed below the profile details.
4. The administrator can:

   * Return to the Dashboard
   * Edit the profile directly from the detail page

Any changes made through this page are also recorded in the activity logs.

## Activity Logs

When the administrator clicks the **Activity Log (Arrow Icon)**:

1. All activities related to the selected profile are displayed.
2. Each log entry shows:

   * Action performed (Created, Updated, Deleted)
   * Admin who performed the action
   * Date and time of the action

## View Activity Details

When the administrator clicks **View Details** inside an activity log:

1. Detailed information about the change is displayed.
2. The system shows:

   * Which fields were modified
   * Old values
   * New values
   * Admin who performed the update
   * Timestamp of the change

This ensures complete tracking and auditing of all profile modifications.

profile pic --  storage/app/public/profiles/
documents pic --  storage/app/public/documents/


login cerdetitals 
Super Admin	superadmin@example.com	password123
Admin	        admin1@example.com	password123
Manager	        admin2@example.com	password123
