<?php

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require_once __DIR__ . '/account/Patient.php';
require_once __DIR__ . '/account/Physician.php';
require_once __DIR__ . '/account/Nurse.php';
require_once __DIR__ . '/account/Pharmacist.php';
require_once __DIR__ . '/account/LabTech.php';
require_once __DIR__ . '/account/Billing.php';
require_once __DIR__ . '/account/Admin.php';
require_once __DIR__ . '/account/Physician.php';
require_once __DIR__ . '/account/Surgeon.php';
require_once __DIR__ . '/account/Radiologist.php';
require_once __DIR__ . '/account/Receptionist.php';
require_once __DIR__ . '/account/Ems.php';
require_once __DIR__ . '/account/Therapist.php';
require_once __DIR__ . '/account/role.php';
require_once __DIR__ . '/account/blood.php';
require_once __DIR__ . '/account/prefix.php';
require_once __DIR__ . '/account/suffix.php';
require_once __DIR__ . '/account/ParentRelationship.php';
require_once __DIR__ . '/account/Gaurduan.php';
require_once __DIR__ . '/Point.php';
require_once __DIR__ . '/services/Institution.php';

use account\Patient;
use account\Physician;
use account\Nurse;
use account\Pharmacist;
use account\LabTech;
use account\Billing;
use account\Admin;
use account\Surgeon;
use account\Radiologist;
use account\Receptionist;
use account\Ems;
use account\Therapist;
use account\Guardian;
use account\role;
use account\blood;
use account\prefix;
use account\suffix;
use account\ParentRelationship;
use services\Institution;

// Database connection
$conn = \Connect::getInstance()->getConnection();

function tryRegister($account, $email) {
    try {
        $account->register();
        echo "Created: $email\n";
        return true;
    } catch (Exception $e) {
        echo "Skipped: $email (exists)\n";
        return false;
    }
}

// ============ PATIENTS ============
$patient1 = new Patient("John", "Doe", "Michael", prefix::Mr, null, role::PATIENT, "Male", "555-0101", new Point(40.7128, -74.0060), "patient@test.com", 35, blood::APos, "password123", "Patient account");
tryRegister($patient1, "patient@test.com");

$patient2 = new Patient("Emily", "Chen", "Liu", prefix::Ms, null, role::PATIENT, "Female", "555-0102", new Point(40.7589, -73.9851), "emily@test.com", 28, blood::ONeg, "password123", "Patient");
tryRegister($patient2, "emily@test.com");

$patient3 = new Patient("Michael", "Brown", "David", prefix::Mr, null, role::PATIENT, "Male", "555-0103", new Point(40.7484, -73.9857), "michael@test.com", 45, blood::BPos, "password123", "Patient");
tryRegister($patient3, "michael@test.com");

$patient4 = new Patient("Sarah", "Davis", "Ann", prefix::Mrs, suffix::Jr, role::PATIENT, "Female", "555-0104", new Point(40.7061, -74.0088), "sarah@test.com", 32, blood::ABPos, "password123", "Patient");
tryRegister($patient4, "sarah@test.com");

$patient5 = new Patient("Robert", "Wilson", "James", prefix::Mr, null, role::PATIENT, "Male", "555-0105", new Point(40.7282, -73.7949), "robert@test.com", 52, blood::ANeg, "password123", "Patient");
tryRegister($patient5, "robert@test.com");

// Child patients for guardian relationships
$child1 = new Patient("Emma", "Doe", "Rose", prefix::Ms, null, role::PATIENT, "Female", "555-0151", new Point(40.7128, -74.0060), "emma@test.com", 8, blood::APos, "password123", "Child patient");
tryRegister($child1, "emma@test.com");

$child2 = new Patient("Jack", "Doe", "Thomas", prefix::Mr, null, role::PATIENT, "Male", "555-0152", new Point(40.7128, -74.0060), "jack@test.com", 5, blood::ONeg, "password123", "Child patient");
tryRegister($child2, "jack@test.com");

// ============ PHYSICIANS ============
$doctor1 = new Physician("Dr. James", "Thompson", "Robert", prefix::Dr, suffix::MD, role::PHYSICIAN, "Male", "555-0201", new Point(40.7400, -74.0200), "doctor1@test.com", 55, blood::APos, "password123", "Cardiologist");
tryRegister($doctor1, "doctor1@test.com");

$doctor2 = new Physician("Dr. Lisa", "Anderson", "Marie", prefix::Dr, suffix::MD, role::PHYSICIAN, "Female", "555-0202", new Point(40.7500, -73.9800), "doctor2@test.com", 42, blood::ONeg, "password123", "Pediatrician");
tryRegister($doctor2, "doctor2@test.com");

// ============ SURGEONS ============
$surgeon1 = new Surgeon("Dr. William", "Garcia", "Carlos", prefix::Dr, suffix::MD, role::SURGEON, "Male", "555-0203", new Point(40.7400, -74.0200), "surgeon@test.com", 48, blood::BPos, "password123", "General Surgeon");
tryRegister($surgeon1, "surgeon@test.com");

// ============ NURSES ============
$nurse1 = new Nurse("Nancy", "Taylor", "Rose", prefix::Ms, null, role::NURSE, "Female", "555-0301", new Point(40.7350, -74.0100), "nurse1@test.com", 31, blood::APos, "password123", "Head Nurse");
tryRegister($nurse1, "nurse1@test.com");

$nurse2 = new Nurse("Kevin", "Martinez", "Luis", prefix::Mr, null, role::NURSE, "Male", "555-0302", new Point(40.7450, -73.9900), "nurse2@test.com", 29, blood::BPos, "password123", "Nurse");
tryRegister($nurse2, "nurse2@test.com");

// ============ PHARMACISTS ============
$pharmacist1 = new Pharmacist("Dr. Susan", "Jackson", "May", prefix::Dr, suffix::PhD, role::PHARMACIST, "Female", "555-0401", new Point(40.7250, -74.0300), "pharmacist@test.com", 48, blood::ABPos, "password123", "Chief Pharmacist");
tryRegister($pharmacist1, "pharmacist@test.com");

// ============ RADIOLOGISTS ============
$radiologist1 = new Radiologist("Dr. Mark", "Lee", "Chen", prefix::Dr, suffix::MD, role::RADIOLOGIST, "Male", "555-0402", new Point(40.7250, -74.0300), "radiologist@test.com", 44, blood::ONeg, "password123", "Radiologist");
tryRegister($radiologist1, "radiologist@test.com");

// ============ RECEPTIONISTS ============
$receptionist1 = new Receptionist("Amy", "Wilson", "Grace", prefix::Ms, null, role::RECEPTIONIST, "Female", "555-0403", new Point(40.7350, -74.0100), "receptionist@test.com", 26, blood::APos, "password123", "Front Desk");
tryRegister($receptionist1, "receptionist@test.com");

// ============ LAB TECH ============
$labtech = new LabTech("Jane", "Smith", "Ellen", prefix::Ms, null, role::LAB_TECH, "Female", "555-0601", new Point(40.7589, -73.9851), "labtech@test.com", 28, blood::ONeg, "password123", "Lab Tech account");
tryRegister($labtech, "labtech@test.com");

// ============ EMS ============
$ems1 = new Ems("Thomas", "Brown", "James", prefix::Mr, null, role::EMS, "Male", "555-0602", new Point(40.7400, -74.0200), "ems@test.com", 32, blood::ANeg, "password123", "Paramedic");
tryRegister($ems1, "ems@test.com");

// ============ THERAPIST ============
$therapist1 = new Therapist("Dr. Rachel", "Green", "Anne", prefix::Dr, suffix::PhD, role::THERAPIST, "Female", "555-0603", new Point(40.7500, -73.9800), "therapist@test.com", 39, blood::BPos, "password123", "Physical Therapist");
tryRegister($therapist1, "therapist@test.com");

// ============ BILLING ============
$billing = new Billing("Bob", "Johnson", "William", prefix::Mr, null, role::BILLING, "Male", "555-0701", new Point(40.7484, -73.9857), "billing@test.com", 42, blood::BPos, "password123", "Billing account");
tryRegister($billing, "billing@test.com");

// ============ ADMIN ============
$admin = new Admin("Alice", "Williams", "Marie", prefix::Mrs, suffix::PhD, role::ADMIN, "Female", "555-0501", new Point(40.7061, -74.0088), "admin@test.com", 38, blood::ABPos, "password123", "Admin account");
tryRegister($admin, "admin@test.com");

// ============ GET USER IDS ============
// Get user IDs from database
$getUserId = function($email) use ($conn) {
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($id);
    $stmt->fetch();
    $stmt->close();
    return $id ?? null;
};

// Patient IDs
$patient1Id = $getUserId("patient@test.com");
$patient2Id = $getUserId("emily@test.com");  // Emily = guardian/parent
$patient3Id = $getUserId("michael@test.com");
$patient4Id = $getUserId("sarah@test.com");
$patient5Id = $getUserId("robert@test.com");

// Child patient IDs
$child1Id = $getUserId("emma@test.com");
$child2Id = $getUserId("jack@test.com");

// ============ ASSIGN GUARDIAN-PATIENT RELATIONSHIPS ============
echo "\nAssigning guardian relationships...\n";

if ($patient2Id && $child1Id) {
    $guardian = Guardian::getUserById($patient2Id);
    if ($guardian) {
        if ($guardian->addChild($child1Id, ParentRelationship::MOTHER)) {
            echo "Linked emily@test.com as mother of emma@test.com\n";
        }
    }
}

if ($patient2Id && $child2Id) {
    $guardian = Guardian::getUserById($patient2Id);
    if ($guardian) {
        if ($guardian->addChild($child2Id, ParentRelationship::MOTHER)) {
            echo "Linked emily@test.com as mother of jack@test.com\n";
        }
    }
}

$doctor1Id = $getUserId("doctor1@test.com");
$doctor2Id = $getUserId("doctor2@test.com");
$surgeon1Id = $getUserId("surgeon@test.com");
$nurse1Id = $getUserId("nurse1@test.com");
$nurse2Id = $getUserId("nurse2@test.com");
$pharmacist1Id = $getUserId("pharmacist@test.com");
$radiologist1Id = $getUserId("radiologist@test.com");
$receptionist1Id = $getUserId("receptionist@test.com");
$labtechId = $getUserId("labtech@test.com");
$ems1Id = $getUserId("ems@test.com");
$therapist1Id = $getUserId("therapist@test.com");
$billingId = $getUserId("billing@test.com");
$adminId = $getUserId("admin@test.com");

// ============ ASSIGN STAFF TO INSTITUTIONS ============
function assignToInstitution($conn, $userId, $role, $institutionId) {
    // Check if already assigned
    $check = $conn->prepare("SELECT id FROM institution_user WHERE user_id = ? AND institution_id = ?");
    $check->bind_param("ii", $userId, $institutionId);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        $check->close();
        return false;
    }
    $check->close();

    $stmt = $conn->prepare("INSERT INTO institution_user (institution_id, user_id, role) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $institutionId, $userId, $role);
    $stmt->execute();
    $stmt->close();
    return true;
}

echo "\nAssigning staff to institutions...\n";

// Assign physicians to hospital (id 6 = Baptist Medical Center)
if ($doctor1Id) {
    if (assignToInstitution($conn, $doctor1Id, role::PHYSICIAN->value, 6)) echo "Assigned doctor1 to institution 6\n";
}
if ($doctor2Id) {
    if (assignToInstitution($conn, $doctor2Id, role::PHYSICIAN->value, 8)) echo "Assigned doctor2 to institution 8\n";
}

// Assign surgeon
if ($surgeon1Id) {
    if (assignToInstitution($conn, $surgeon1Id, role::SURGEON->value, 6)) echo "Assigned surgeon to institution 6\n";
}

// Assign nurses
if ($nurse1Id) {
    if (assignToInstitution($conn, $nurse1Id, role::NURSE->value, 6)) echo "Assigned nurse1 to institution 6\n";
}
if ($nurse2Id) {
    if (assignToInstitution($conn, $nurse2Id, role::NURSE->value, 8)) echo "Assigned nurse2 to institution 8\n";
}

// Assign pharmacist to pharmacy
if ($pharmacist1Id) {
    if (assignToInstitution($conn, $pharmacist1Id, role::PHARMACIST->value, 10)) echo "Assigned pharmacist to institution 10\n";
}

// Assign radiologist
if ($radiologist1Id) {
    if (assignToInstitution($conn, $radiologist1Id, role::RADIOLOGIST->value, 6)) echo "Assigned radiologist to institution 6\n";
}

// Assign receptionist
if ($receptionist1Id) {
    if (assignToInstitution($conn, $receptionist1Id, role::RECEPTIONIST->value, 8)) echo "Assigned receptionist to institution 8\n";
}

// Assign lab tech
if ($labtechId) {
    if (assignToInstitution($conn, $labtechId, role::LAB_TECH->value, 15)) echo "Assigned labtech to institution 15\n";
}

// Assign EMS
if ($ems1Id) {
    if (assignToInstitution($conn, $ems1Id, role::EMS->value, 7)) echo "Assigned EMS to institution 7\n";
}

// Assign therapist
if ($therapist1Id) {
    if (assignToInstitution($conn, $therapist1Id, role::THERAPIST->value, 6)) echo "Assigned therapist to institution 6\n";
}

// Assign billing
if ($billingId) {
    if (assignToInstitution($conn, $billingId, role::BILLING->value, 6)) echo "Assigned billing to institution 6\n";
}

// Assign admin to multiple institutions
if ($adminId) {
    if (assignToInstitution($conn, $adminId, role::ADMIN->value, 6)) echo "Assigned admin to institution 6\n";
    if (assignToInstitution($conn, $adminId, role::ADMIN->value, 8)) echo "Assigned admin to institution 8\n";
}

echo "\nTest data setup complete!\n";