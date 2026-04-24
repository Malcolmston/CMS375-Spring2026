# Med Health application

### Team members:
* Malcolm
* Dylan
* Alex

### How to run the project:

**Option 1 (php composer):**
1. Clone the repository: `git clone https://github.com/Malcolm-D/Med-Health-Application.git`
2. Run `composer install` to install dependencies
3. Create a `.env` file in the project root with your database credentials (see the basic `.env` example below)
4. Import the SQL files into your database in this order:
    1. `sql/database.sql`
    2. `sql/table.sql`
    3. `sql/trigger.sql`
    4. `sql/function.sql`
    5. `sql/view.sql`
    6. `sql/procedure.sql`
    7. `sql/event.sql`
5. Apply the seed data files from `sql/data/`:
    - `allergy.sql`, `institution.sql`, `interactions.sql`, `medicine.sql`, `vaccine.sql`, `visit.sql`
6. (Optional) Generate a self-signed certificate for HTTPS:
```bash
openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
    -keyout /etc/apache2/ssl/server.key \
    -out /etc/apache2/ssl/server.crt \
    -subj "/C=US/ST=State/L=City/O=Organization/OU=Department/CN=localhost" \
    -addext "basicConstraints=CA:FALSE" \
    -addext "subjectAltName=DNS:localhost,IP:127.0.0.1"
```

**Option 2 (php with docker):**
1. Clone the repository: `git clone https://github.com/Malcolm-D/Med-Health-Application.git`
2. Run `docker-compose up -d` or `docker compose up -d` to start the development server
3. Open `http://localhost:8080` or `https://localhost:8443` in your browser
4. Run `docker exec -it spring2026-web php /var/www/html/basic.php` to run the testing users php file
> Note: if in docker run
> `docker exec -it <container_name> sh -c "mysql -u user -pPASSWORD db < /path/to/file.sql"`

**Option 3 (php with xampp):**
1. Clone the repository: `git clone https://github.com/Malcolm-D/Med-Health-Application.git`
2. Place the project folder inside your XAMPP `htdocs` directory
3. Start Apache and MySQL from the XAMPP control panel
4. Create a database in phpMyAdmin (or via CLI) and create a `.env` file in the project root with your credentials (see the basic `.env` example below)
5. Run `composer install` in the project root to install dependencies
6. Import the SQL files into your database in this order:
    1. `sql/database.sql`
    2. `sql/table.sql`
    3. `sql/trigger.sql`
    4. `sql/function.sql`
    5. `sql/view.sql`
    6. `sql/procedure.sql`
    7. `sql/event.sql`
7. Apply the seed data files from `sql/data/`:
    - `allergy.sql`, `institution.sql`, `interactions.sql`, `medicine.sql`, `vaccine.sql`, `visit.sql`
8. Open `http://localhost/Med-Health-Application/` in your browser

> users using ** docker compose ** with gain accsess to the mailpit server at `http://localhost:8025`

#### basic .env

> Go to 'https://newsapi.org/docs' to get an API key for the news api

```dotenv
NEWS_API_KEY=<api_key>
DB_HOST=mysql
DB_PORT=3306
DB_USER=app
DB_PASS=app
DB_NAME=med_helth
MAIL_HOST=mailpit
MAIL_PORT=1025
```

### Diagrams

- **[er.drawio](er.drawio)** — Database ER diagram showing all 18 tables and their relationships
- **[flow.drawio](flow.drawio)** — PHP application flow diagram showing request routing, classes, and data flow

---

### routing diagram:

```mermaid
journey
    title Med Health User Journey
    section Discovery
        Visit home page: 5: Patient, Staff, Admin, Institution
        Browse services and about pages: 4: Patient
        Read blog and FAQ: 3: Patient
    section Onboarding
        Register new account: 3: Patient
        Log in: 4: Patient, Staff, Admin, Institution
        Reset forgotten password: 2: Patient, Staff
    section Patient Care
        View patient dashboard: 5: Patient
        Check upcoming appointments: 5: Patient
        Review prescriptions: 5: Patient
        View lab results: 4: Patient
        Browse visit history: 4: Patient
        Find nearby clinics on map: 4: Patient
        Manage schedule: 4: Patient
    section Staff Workflow
        View staff dashboard: 5: Staff
        Access role-specific dashboard: 5: Staff
        Search for a patient: 4: Staff
        Search medicine catalog: 4: Staff
        Check drug interactions: 4: Staff
        Look up diagnoses: 4: Staff
        Find nearest institutions: 3: Staff
    section Administration
        Manage users via admin dashboard: 5: Admin
        Manage institution settings: 5: Institution
    section Sign Out
        Log out: 5: Patient, Staff, Admin, Institution
```

------

## User Role Capabilities

There are 12 roles. The tables below are derived directly from each class's trait composition.

### Capability matrix

`✅` = full access · `📖` = read-only · `➕` = create/write · `❌` = not available

| Capability | Patient | Guardian | Physician | Surgeon | Nurse | Pharmacist | Radiologist | Lab Tech | Receptionist | EMS | Therapist | Billing | Admin |
|---|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|
| **Login / register** | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| **Login with staff ID** | ❌ | ❌ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| **Change own password** | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| **Edit own profile** | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| **Create / cancel visits** | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ | ❌ | ❌ | ✅ | ❌ | ❌ | ❌ | ❌ |
| **View patient visits** | 📖 own | 📖 deps | ✅ | ✅ | ✅ | ❌ | ❌ | ❌ | ✅ | ❌ | ❌ | ❌ | ❌ |
| **Write diagnoses** | ❌ | ❌ | ✅ | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ | ❌ |
| **Create prescriptions** | ❌ | ❌ | ✅ | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **View / fill prescriptions** | 📖 own | 📖 deps | ✅ | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **Check drug interactions** | ❌ | ❌ | ✅ | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **Check allergy conflicts** | ❌ | ❌ | ✅ | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **Request prescription refill** | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **View own allergies / diagnoses** | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **View staff & institution roster** | ❌ | ❌ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| **View patient list** | ❌ | ❌ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| **Manage guardians / dependents** | ❌ | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **Hire / fire staff** | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ✅ |
| **Assign / revoke roles** | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ✅ |
| **Create institutions** | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ✅ |
| **Soft-delete / restore users** | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ✅ |
| **Hard-delete users** | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ✅ |
| **Paginated user / institution list** | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ✅ |

---

### Per-role detail

#### Patient — `account/Patient.php`
Extends `Account` · traits: `EditableUserTrait`, `VisitTrait`, `PrescribableTrait`

| Method | Description |
|---|---|
| `login(email, password)` | Authenticates against `view_users` (no role check) |
| `register()` | Inserts new patient record via `CALL insert_user()` |
| `getMyVisits()` | All visits for this patient from `view_full_visit` |
| `createVisit(...)` | Schedules a new visit via `CALL create_visit()` |
| `cancelVisit(visitId)` | Cancels a scheduled visit |
| `getMyPrescriptions()` | Own prescription history |
| `requestRenewal(prescriptionId)` | Requests a refill from the prescribing doctor |
| `getMyAllergies()` | Own allergy records |
| `getMyDiagnoses()` | Own diagnosis records |
| `changeMyPassword(old, new)` | Verifies old hash then updates via `CALL update_password()` |
| `updateUserProfile(...)` | Updates own profile via `CALL update_user()` |

---

#### Guardian — `account/Gaurduan.php`
Extends `Patient` (inherits all Patient capabilities)

| Method | Description |
|---|---|
| `addChild(patientId, relationship)` | Links a dependent patient via `CALL add_guardian()` |
| `getMyPatients()` | All patients this guardian is responsible for |
| `getMyDependents()` | Alias — same result set as `getMyPatients()` |
| `getGuardiansForPatient(patientId)` | Lists all guardians for a given patient |

---

#### Physician — `account/Physician.php`
Extends `Account` · traits: `DiagnosibleTrait`, `EmployedTrait`, `PrescribableTrait`, `VisitTrait`, `StaffLoginTrait`

| Method | Description |
|---|---|
| `login(email, password)` | Role-gated to `PHYSICIAN` via `view_user_role_pwd` |
| `loginWithId(email, password, employeeId)` | Login with staff employee ID |
| `diagnose(patientId, condition, severity, notes)` | Creates a diagnosis record |
| `updateDiagnosis(diagnosisId, severity, notes)` | Edits an existing diagnosis |
| `getDiagnosesByPatient(patientId)` | Retrieves all diagnoses for a patient |
| `createPrescription(patientId, notes, issueDate, expireDate)` | Opens a new prescription |
| `addPrescriptionItem(prescriptionId, medicine, ...)` | Adds a medicine line to a prescription |
| `addVaccineItem(prescriptionId, vaccine, ...)` | Adds a vaccine line to a prescription |
| `renewPrescription(prescriptionId, expireDate)` | Extends a prescription's expiry |
| `cancelPrescription(prescriptionId)` | Voids a prescription |
| `checkDrugInteractions(medicineA, medicineB)` | Safety check before prescribing |
| `checkAllergyMedicationConflict(patientId, medicine)` | Allergy safety check |
| `getRenewalRequests()` | Lists refill requests for the doctor's own prescriptions |
| `createVisit(...)` / `cancelVisit(visitId)` | Manage patient appointments |
| `createDoctorVisit(visitId, doctorId, notes, diagnosis)` | Records clinical notes for a visit |
| `getPatients()` / `getPatientById(id)` | Search/view patients at the institution |
| `getAppointments(institutions, status, limit)` | Upcoming appointments at the institution |

---

#### Surgeon — `account/Surgeon.php`
Extends `Account` · same traits as **Physician**

Identical capabilities to Physician. Separate class for role-gating — a `SURGEON` cannot log in as a `PHYSICIAN` and vice versa.

---

#### Nurse — `account/Nurse.php`
Extends `Account` · traits: `DiagnosibleTrait`, `EmployedTrait`, `VisitTrait`, `StaffLoginTrait`

| Method | Description |
|---|---|
| `diagnose(...)` / `updateDiagnosis(...)` | Can record and update diagnoses |
| `createVisit(...)` / `cancelVisit(...)` | Can schedule and cancel appointments |
| `getVisitsByPatient(patientId)` | View all visits for a patient |
| `getPatients()` / `getPatientById(id)` | Browse patient list at institution |
| `getAppointments(...)` | View upcoming appointments |
| *(no prescription access)* | Cannot create or view prescriptions |

---

#### Pharmacist — `account/Pharmacist.php`
Extends `Account` · traits: `EmployedTrait`, `PrescribableTrait`, `StaffLoginTrait`

| Method | Description |
|---|---|
| `getPrescriptionsToFill(institutions)` | Queues prescriptions awaiting dispensing |
| `addPrescriptionItem(...)` / `addVaccineItem(...)` | Can add items to existing prescriptions |
| `cancelPrescription(...)` / `renewPrescription(...)` | Manage prescription status |
| `checkDrugInteractions(a, b)` | Drug safety check |
| `checkAllergyMedicationConflict(...)` | Allergy safety check |
| `checkInteraction(type1, id1, type2, id2)` | Generic medicine/vaccine interaction check |
| *(no visit or diagnosis access)* | Cannot create visits or diagnoses |

---

#### Radiologist — `account/Radiologist.php`
Extends `Account` · traits: `DiagnosibleTrait`, `EmployedTrait`, `StaffLoginTrait`

| Method | Description |
|---|---|
| `diagnose(...)` / `updateDiagnosis(...)` | Records radiology findings as diagnoses |
| `getDiagnosesByPatient(patientId)` | Reads diagnoses for a patient |
| `getPatients()` / `getPatientById(id)` | Browse patients at institution |
| *(no prescription or visit access)* | Cannot prescribe or schedule visits |

---

#### Lab Tech — `account/LabTech.php`
Extends `Account` · traits: `DiagnosibleTrait`, `EmployedTrait`, `StaffLoginTrait`

Same interface as **Radiologist** — can record diagnoses (lab results) and view patients, but cannot prescribe or schedule visits.

---

#### Receptionist — `account/Receptionist.php`
Extends `Account` · traits: `EmployedTrait`, `VisitTrait`, `StaffLoginTrait`

| Method | Description |
|---|---|
| `createVisit(...)` / `cancelVisit(visitId)` | Schedules and cancels patient appointments |
| `getVisitsByPatient(patientId)` | Views all visits for a patient |
| `countActiveVisits(patientId)` | Counts upcoming scheduled visits |
| `getAppointments(institutions, status, limit)` | Institution-wide appointment queue |
| `getPatients()` / `getPatientById(id)` | Browse patient list |
| *(no prescription or diagnosis access)* | Cannot prescribe or diagnose |

---

#### EMS — `account/Ems.php`
Extends `Account` · traits: `DiagnosibleTrait`, `EmployedTrait`, `StaffLoginTrait`

| Method | Description |
|---|---|
| `diagnose(...)` / `updateDiagnosis(...)` | Records field diagnoses |
| `getDiagnosesByPatient(patientId)` | Reads existing diagnoses |
| `getPatients()` / `getPatientById(id)` | Look up patients |
| *(no prescription, visit scheduling, or admin access)* | Emergency triage only |

---

#### Therapist — `account/Therapist.php`
Extends `Account` · traits: `DiagnosibleTrait`, `EmployedTrait`, `StaffLoginTrait`

Same interface as **EMS** — can record and read diagnoses and view patients. No prescription or visit-scheduling access.

---

#### Billing — `account/Billing.php`
Extends `Account` · traits: `EmployedTrait`, `StaffLoginTrait`

| Method | Description |
|---|---|
| `viewMyInstitutions()` | Institutions this billing user is associated with |
| `getPatients()` / `getPatientById(id)` | Look up patients for billing purposes |
| `getAppointments(institutions, ...)` | View appointment schedule |
| `getPrescriptionsToFill(institutions)` | View prescriptions (read-only for billing audit) |
| *(no clinical write access)* | Cannot diagnose, prescribe, or schedule visits |

---

#### Admin — `account/Admin.php`
Extends `Account` · traits: `EmployedTrait`, `EditableUserTrait`, `AdminEditableTrait`
Login uses `adminid` (separate from `employid`).

| Method | Description |
|---|---|
| `hire(userId, institutionId, role)` | Assigns a user to an institution with a role |
| `fire(institutionUserId)` | Removes an employee from an institution |
| `terminateEmployee(institutionUserId)` | Marks employment as terminated |
| `updateEmployeeRole(institutionUserId, newRole)` | Changes a staff member's role |
| `assignRole(userId, role)` | Grants a user an additional role |
| `revokeRole(userId, role)` | Removes a role from a user |
| `createInstitution(name, type, phone, email, address)` | Registers a new institution |
| `viewAllStaff()` | Lists all staff system-wide |
| `viewAllInstitutions()` | Lists all institutions |
| `viewEmployees()` / `viewEmployee(id)` | Browse employees at admin's institution |
| `viewInstitutionDoctors(id)` / `viewInstitutionNurses(id)` / `viewInstitutionPharmacists(id)` | Filtered staff views |
| `getUsers(filter, search, page, perPage)` | Paginated user list with search |
| `getUserCounts()` | Counts by role / status |
| `getInstitutions(page, perPage)` / `getInstitutionCount()` | Paginated institution management |
| `getExpiredPrescriptions()` | Audit view of expired prescriptions |
| `softDeleteUser(userId)` | Soft-deletes a user (sets `deleted_at`) |
| `restoreUser(userId)` | Reverses a soft delete |
| `hardDeleteUser(userId)` | Permanently removes a user record |
| `updateUserProfile(userId, ...)` | Admin-edits any user's profile |

---

## Important Code — Functions & Snippets

### `Connect::getInstance()` — Singleton DB connection
**File:** `Connect.php:13`

All classes share one MySQL connection. Never call `new mysqli()` directly.

```php
// Connect.php
public static function getInstance(): self
{
    if (self::$instance === null) {
        self::$instance = new self();
    }
    return self::$instance;
}

public function getConnection(): mysqli
{
    if ($this->conn instanceof mysqli && $this->conn->ping()) {
        return $this->conn;
    }
    // reconnects automatically from env vars
    $this->conn = new mysqli(
        getenv('DB_HOST') ?: '127.0.0.1',
        getenv('DB_USER') ?: 'app',
        getenv('DB_PASS') ?: 'app',
        getenv('DB_NAME') ?: 'app',
        (int)(getenv('DB_PORT') ?: 3308)
    );
    $this->conn->set_charset('utf8mb4');
    return $this->conn;
}
```

---

### `Account::getUserById()` — Load any user by ID
**File:** `account/Account.php:225`

Reads from the `view_user_roles` view which joins the `users` and `user_role` tables. Uses `ST_X`/`ST_Y` to unpack the MySQL `POINT` geometry column into a PHP `Point` object.

```php
public static function getUserById(int $id): static
{
    $instance = new static();
    $sql = "SELECT *, ST_X(location) AS loc_x, ST_Y(location) AS loc_y
            FROM view_user_roles WHERE id = ? LIMIT 1";
    $stmt = $instance->getConnection()->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    $instance->location = new Point((float)$row['loc_x'], (float)$row['loc_y']);
    $instance->role     = role::from($row['role']);
    // ... sets all other fields
    return $instance;
}
```

---

### `Account::encryptPassword()` / `verifyPassword()` — Password hashing
**File:** `account/Account.php:201`

Bcrypt with cost 12. Always use these — never store plain text.

```php
public static function encryptPassword(string $password): string
{
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

public static function verifyPassword(string $password, string $hash): bool
{
    return password_verify($password, $hash);
}
```

---

### `StaffLoginTrait::login()` — Role-gated staff login
**File:** `account/StaffLoginTrait.php:9`

Used by `Physician`, `Nurse`, `Pharmacist`, etc. Each concrete class implements `staffRole()` to return its own `role` enum value, so the same trait enforces role separation at login.

```php
function login(string $username, string $password): bool
{
    $role = $this->staffRole()->value;  // e.g. 'PHYSICIAN'
    $sql  = "SELECT id, password FROM view_user_role_pwd
             WHERE email = ? AND role = ? LIMIT 1";
    $stmt = $this->getConnection()->prepare($sql);
    $stmt->bind_param('ss', $username, $role);
    $stmt->execute();
    $stmt->bind_result($userId, $hash);
    if (!$stmt->fetch()) { $stmt->close(); return false; }
    $stmt->close();

    if (!self::verifyPassword($password, $hash)) return false;
    $this->id = $userId;
    return true;
}
```

---

### `PrescribableTrait::checkDrugInteractions()` — Drug interaction safety check
**File:** `account/PrescribableTrait.php:263`

Wraps the SQL function `check_drug_interactions()`. Physicians call this before finalising a prescription. Returns the interaction record (severity, description, recommendation) or empty array if safe.

```php
public function checkDrugInteractions(Medicine $a, Medicine $b): array
{
    $stmt = $this->getConnection()->prepare(
        "SELECT check_drug_interactions(?, ?) AS result"
    );
    $stmt->bind_param('ii', $a->getId(), $b->getId());
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $decoded = json_decode($row['result'] ?? '{}', true);
    return (is_array($decoded) && !empty($decoded)) ? $decoded : [];
}
```

---

### `PrescribableTrait::checkAllergyMedicationConflict()` — Allergy safety check
**File:** `account/PrescribableTrait.php:239`

Calls the SQL function `check_allergy_medication_conflict()` which matches the medicine's `drug_class` or `generic_name` against the patient's recorded allergies.

```php
public function checkAllergyMedicationConflict(int $patientId, Medicine $medicine): array
{
    $stmt = $this->getConnection()->prepare(
        "SELECT check_allergy_medication_conflict(?, ?) AS result"
    );
    $stmt->bind_param('ii', $patientId, $medicine->getId());
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return json_decode($row['result'] ?? '{}', true) ?: [];
}
```

---

### `VisitTrait::createVisit()` — Schedule a patient visit
**File:** `account/VisitTrait.php:22`

Delegates to the `create_visit` stored procedure. The `VisitType` enum enforces valid visit types at the PHP level before the call reaches the DB.

```php
public function createVisit(
    int $patientId, int $institutionId, VisitType $visitType,
    DateTime $scheduledAt, string $reason, string $notes
): bool {
    $stmt = $this->getConnection()->prepare("CALL create_visit(?, ?, ?, ?, ?, ?)");
    $typeVal      = $visitType->value;
    $scheduledStr = $scheduledAt->format('Y-m-d H:i:s');
    $stmt->bind_param('iissss', $patientId, $institutionId, $typeVal, $scheduledStr, $reason, $notes);
    $ok = $stmt->execute() && $stmt->affected_rows > 0;
    $stmt->close();
    return $ok;
}
```

---

### `Account::generatePasswordResetToken()` / `validatePasswordResetToken()` — Forgot-password flow
**File:** `account/Account.php:354`

Generates a cryptographically random 64-char hex token, stores it via the `generate_password_reset_token` procedure with a 1-hour expiry, then validates it on the reset page.

```php
public static function generatePasswordResetToken(string $email): string|false
{
    $token   = bin2hex(random_bytes(32));          // 64-char hex
    $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
    $stmt = $instance->getConnection()->prepare(
        "CALL generate_password_reset_token(?, ?, ?)"
    );
    $stmt->bind_param("sss", $email, $token, $expires);
    $stmt->execute();
    return $stmt->affected_rows > 0 ? $token : false;
}

public static function validatePasswordResetToken(string $token): int|false
{
    // checks view_password_reset_tokens; returns user_id or false if expired
}
```

---

### `Account::getNearestInstitutions()` — Geospatial institution lookup
**File:** `account/Account.php:317`

Calls the SQL function `get_nearest_institutions()` which uses the Haversine formula (6371 km earth radius) to rank institutions by distance. Returns JSON decoded to an array.

```php
public static function getNearestInstitutions(float $lat, float $lng, int $limit = 100): array
{
    $stmt = $conn->prepare("SELECT get_nearest_institutions(?, ?, ?) AS result");
    $stmt->bind_param("dii", $lat, $lng, $limit);
    $stmt->execute();
    $row  = $stmt->get_result()->fetch_assoc();
    return json_decode($row['result'] ?? '[]', true) ?: [];
}
```

**SQL (`sql/function.sql:1412`):**
```sql
CREATE FUNCTION get_nearest_institutions(p_lat DECIMAL(10,6), p_lng DECIMAL(10,6), p_limit INT)
    RETURNS JSON READS SQL DATA
BEGIN
    RETURN (SELECT JSON_ARRAYAGG(JSON_OBJECT(
        'id', id, 'name', name, 'distance_km', distance_km
    )) FROM (
        SELECT *, (6371 * ACOS(
            COS(RADIANS(p_lat)) * COS(RADIANS(loc_x)) *
            COS(RADIANS(loc_y) - RADIANS(p_lng)) +
            SIN(RADIANS(p_lat)) * SIN(RADIANS(loc_x))
        )) AS distance_km
        FROM view_institution_with_location
        ORDER BY distance_km ASC LIMIT p_limit
    ) AS nearest);
END
```

---

### `sql/function.sql` — Key SQL functions at a glance

| Function | Purpose |
|---|---|
| `has_role(user_id, role)` | Check if a user holds a specific role |
| `is_staff(user_id)` | True if user is any non-patient staff role |
| `is_admin(user_id)` | True if user has ADMIN role |
| `search_patients(term, limit)` | Full-name LIKE search → JSON array |
| `search_medicine(term)` | Generic/brand name LIKE search → JSON array |
| `check_drug_interactions(id1, id2)` | Returns interaction record or `{}` |
| `check_interaction(type1, id1, type2, id2)` | Generic medicine/vaccine interaction check |
| `check_allergy_medication_conflict(patient, med)` | Matches drug class / generic name vs patient allergies |
| `get_active_prescriptions(patient_id)` | All active prescriptions → JSON |
| `prescription_is_expired(id)` | True if status=expired or expire_date < today |
| `count_active_visits(patient_id)` | Count upcoming SCHEDULED visits |
| `get_nearest_institutions(lat, lng, limit)` | Haversine-sorted institution list → JSON |
| `full_name(user_id)` | Returns `"firstname lastname"` string |

---

### `Mail::sendTemplate()` — Templated transactional email
**File:** `services/Mail.php:55`

All emails go through this. It `ob_start()`/`include`s a PHP template from `services/templates/`, captures the rendered HTML, then hands it to PHPMailer pointing at the Mailpit SMTP container.

```php
private static function sendTemplate($to, $from, $subject, $template, $data): bool
{
    $templatePath = __DIR__ . '/templates/' . $template;
    ob_start();
    extract($data, EXTR_SKIP);   // variables become available inside the template
    include $templatePath;
    $message = ob_get_clean();
    return self::send($to, $from, $subject, $message);
}
```

Example call site:
```php
Mail::sendPasswordReset($fullName, $email, $resetLink, 60);
Mail::sendAppointmentConfirmed($fullName, $email, $date, $time, $provider, $location);
Mail::sendLabResults($fullName, $email, $labName, $testName, $resultDate);
```

---

### `point.c` — C geocoding UDF helpers
**File:** `sql/c/point.c`

A native C library (compiled as a MySQL UDF) that geocodes addresses via the Nominatim API. Three key functions:

- **`get_point(address)`** — geocodes an address string to `{lat, lon, display_name}`.
- **`find_nearest(address)`** — progressively strips comma-separated tokens until Nominatim returns a result (handles partial addresses).
- **`quick_search(address)`** — returns up to `QUICK_SEARCH_LIMIT` candidate results.
- **`get_address_parts(address)`** — reverse-geocodes to structured `AddressParts` (house number, road, city, state, postcode, country).

```c
// Fetches raw JSON from any URL using libcurl
static char *fetch_url(const char *url) {
    CURL *curl = curl_easy_init();
    struct ResponseBuffer response = {0};
    response.data = malloc(1);
    curl_easy_setopt(curl, CURLOPT_URL, url);
    curl_easy_setopt(curl, CURLOPT_WRITEFUNCTION, write_callback);
    curl_easy_setopt(curl, CURLOPT_WRITEDATA, &response);
    curl_easy_perform(curl);
    curl_easy_cleanup(curl);
    return response.data;   // caller must free()
}

// Progressive fallback geocoding
Point find_nearest(char *address) {
    // tries "7511 Main Blvd, LA, MO 34908"
    // then  "LA, MO 34908"
    // then  "MO 34908"  <- stops before single token
}
```

---


** What is the project about (background & motivation)? Why did you choose this idea? **

> The aim of this project is to create a unified system that connects patients to care. 
> Amidst a world where medications are prohibitively expensive and medical care becomes less and less
> accessible, there needs to be a system to help the average consumer.


** Who are the target users? **

> Patients, Doctors EMTs, and others in the medical field, such as psychologists.

** What is the context? **

> The medical field currently uses a couple of different systems for managing patient information.
> This creates significant gaps in how patients can receive care. The goal of this project is to create a website that reduces much of the stress that comes with visiting your medical professionals.

> Create a project that can not just bring patients closer to the field of medicine, but also bring some
> transparency to what your care will look like


** What are the websites will be able to serve and how? **
** Include a rough sketch of your idea (if available). **

![notation](allergy.png)

> How will the tasks be distributed among teammates?

> we will all take 5 tables and make the php associated with them

`
Malcom - user, log, backup_log, drug_schedule, vaccines
Dylan - doctor_visit, visit, institution, allergy, user_allergy
Alex - perscription, perscription_item, parent, medicine, medicine_interaction
`
