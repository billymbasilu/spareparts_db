# TODO - Admin Dashboard (Spare Parts System)

- [x] Analyze existing code + schema (database.sql) without modifying it.
- [x] Add admin entry pages (plain PHP) that enforce admin access:
  - [x] admin/dashboard.php (renders existing dashboard)
  - [x] admin/inventory.php (renders existing product CRUD)
  - [x] admin/orders.php (lists orders + order detail + status update)
  - [x] admin/users.php (lists users + delete customer accounts)
- [x] Update admin dashboard links to point to the new entry pages:
  - [x] views/admin/dashboard.php -> inventory.php / orders.php / users.php
- [ ] Manual test checklist:
  - [ ] Login as admin and open /admin/dashboard.php
  - [ ] Open /admin/inventory.php and test product add/edit/delete
  - [ ] Open /admin/orders.php, view order items, update status
  - [ ] Open /admin/users.php and delete a customer account

