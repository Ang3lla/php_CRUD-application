
This PHP CRUD app is a Membership Management System split into two main areas:
1. The User Flow
Registration: A form collects user details and saves them to a MySQL table.
User Home: After signing up, the user is redirected to a personal page.
Password Update: A specific "Change Password" feature allows the user to update their own credentials in the database via an UPDATE query.
2. The Admin Dashboard
Secure Access: Protected by your hardcoded password (for practice purposes).
Full CRUD Control: A central table displays all users (READ). From here, the admin can:
Create: Manually add new users.
Edit: Modify existing user details.
Delete: Remove users from the database.
Key Tech: PHP for logic, MySQL for storage, and Sessions to track whether the person browsing is a standard user or the admin.
