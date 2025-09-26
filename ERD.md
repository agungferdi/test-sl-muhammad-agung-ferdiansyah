# Employee Data Management System - Entity Relationship Diagram (ERD)

## Overview
This document describes the Entity Relationship Diagram for a comprehensive Employee Data Management System. The system is designed to manage employee information, departments, positions, attendance, salaries, and performance evaluations.

## Entities and Relationships

### 1. **Departments** 
- **Purpose**: Organizational units within the company
- **Attributes**:
  - `id` (Primary Key, Auto Increment)
  - `name` (VARCHAR, NOT NULL, UNIQUE) - Department name
  - `description` (TEXT, NULLABLE) - Department description
  - `budget` (DECIMAL, NULLABLE) - Annual budget
  - `head_employee_id` (Foreign Key to employees.id, NULLABLE) - Department head
  - `created_at` (TIMESTAMP)
  - `updated_at` (TIMESTAMP)

### 2. **Positions**
- **Purpose**: Job positions/roles within departments
- **Attributes**:
  - `id` (Primary Key, Auto Increment)
  - `title` (VARCHAR, NOT NULL) - Position title
  - `description` (TEXT, NULLABLE) - Job description
  - `department_id` (Foreign Key to departments.id, NOT NULL)
  - `min_salary` (DECIMAL, NULLABLE) - Minimum salary for position
  - `max_salary` (DECIMAL, NULLABLE) - Maximum salary for position
  - `created_at` (TIMESTAMP)
  - `updated_at` (TIMESTAMP)

### 3. **Employees**
- **Purpose**: Core entity representing company employees
- **Attributes**:
  - `id` (Primary Key, Auto Increment)
  - `employee_number` (VARCHAR, NOT NULL, UNIQUE) - Unique employee identifier
  - `first_name` (VARCHAR, NOT NULL)
  - `last_name` (VARCHAR, NOT NULL)
  - `email` (VARCHAR, NOT NULL, UNIQUE)
  - `phone` (VARCHAR, NULLABLE)
  - `date_of_birth` (DATE, NULLABLE)
  - `hire_date` (DATE, NOT NULL)
  - `department_id` (Foreign Key to departments.id, NOT NULL)
  - `position_id` (Foreign Key to positions.id, NOT NULL)
  - `salary` (DECIMAL, NOT NULL)
  - `status` (ENUM: 'active', 'inactive', 'terminated', DEFAULT 'active')
  - `address` (TEXT, NULLABLE)
  - `emergency_contact` (VARCHAR, NULLABLE)
  - `emergency_phone` (VARCHAR, NULLABLE)
  - `created_at` (TIMESTAMP)
  - `updated_at` (TIMESTAMP)

### 4. **Attendance**
- **Purpose**: Track employee attendance and working hours
- **Attributes**:
  - `id` (Primary Key, Auto Increment)
  - `employee_id` (Foreign Key to employees.id, NOT NULL)
  - `date` (DATE, NOT NULL)
  - `check_in` (TIME, NULLABLE)
  - `check_out` (TIME, NULLABLE)
  - `break_start` (TIME, NULLABLE)
  - `break_end` (TIME, NULLABLE)
  - `total_hours` (DECIMAL, NULLABLE) - Calculated working hours
  - `overtime_hours` (DECIMAL, DEFAULT 0)
  - `status` (ENUM: 'present', 'absent', 'late', 'sick_leave', 'vacation', DEFAULT 'present')
  - `notes` (TEXT, NULLABLE)
  - `created_at` (TIMESTAMP)
  - `updated_at` (TIMESTAMP)

### 5. **Salaries**
- **Purpose**: Track salary payments and history
- **Attributes**:
  - `id` (Primary Key, Auto Increment)
  - `employee_id` (Foreign Key to employees.id, NOT NULL)
  - `pay_period_start` (DATE, NOT NULL)
  - `pay_period_end` (DATE, NOT NULL)
  - `basic_salary` (DECIMAL, NOT NULL)
  - `overtime_pay` (DECIMAL, DEFAULT 0)
  - `bonus` (DECIMAL, DEFAULT 0)
  - `deductions` (DECIMAL, DEFAULT 0)
  - `gross_salary` (DECIMAL, NOT NULL) - Calculated
  - `tax` (DECIMAL, DEFAULT 0)
  - `net_salary` (DECIMAL, NOT NULL) - Calculated
  - `payment_date` (DATE, NULLABLE)
  - `payment_method` (ENUM: 'bank_transfer', 'cash', 'check', DEFAULT 'bank_transfer')
  - `status` (ENUM: 'pending', 'paid', 'cancelled', DEFAULT 'pending')
  - `created_at` (TIMESTAMP)
  - `updated_at` (TIMESTAMP)

### 6. **Performance Evaluations**
- **Purpose**: Track employee performance reviews
- **Attributes**:
  - `id` (Primary Key, Auto Increment)
  - `employee_id` (Foreign Key to employees.id, NOT NULL)
  - `evaluator_id` (Foreign Key to employees.id, NOT NULL) - Manager/HR who conducted evaluation
  - `evaluation_period_start` (DATE, NOT NULL)
  - `evaluation_period_end` (DATE, NOT NULL)
  - `overall_rating` (DECIMAL, NOT NULL) - Scale 1-5
  - `technical_skills` (DECIMAL, NOT NULL)
  - `communication_skills` (DECIMAL, NOT NULL)
  - `teamwork` (DECIMAL, NOT NULL)
  - `leadership` (DECIMAL, NOT NULL)
  - `punctuality` (DECIMAL, NOT NULL)
  - `goals_achieved` (TEXT, NULLABLE)
  - `areas_for_improvement` (TEXT, NULLABLE)
  - `comments` (TEXT, NULLABLE)
  - `status` (ENUM: 'draft', 'completed', 'approved', DEFAULT 'draft')
  - `created_at` (TIMESTAMP)
  - `updated_at` (TIMESTAMP)

## Relationships

### One-to-Many Relationships:

1. **Departments → Employees**
   - One department can have many employees
   - Each employee belongs to one department
   - Foreign Key: `employees.department_id` → `departments.id`

2. **Departments → Positions**
   - One department can have many positions
   - Each position belongs to one department
   - Foreign Key: `positions.department_id` → `departments.id`

3. **Positions → Employees**
   - One position can be held by many employees
   - Each employee has one position
   - Foreign Key: `employees.position_id` → `positions.id`

4. **Employees → Attendance**
   - One employee can have many attendance records
   - Each attendance record belongs to one employee
   - Foreign Key: `attendance.employee_id` → `employees.id`

5. **Employees → Salaries**
   - One employee can have many salary records
   - Each salary record belongs to one employee
   - Foreign Key: `salaries.employee_id` → `employees.id`

6. **Employees → Performance Evaluations (as Employee)**
   - One employee can have many performance evaluations
   - Each evaluation is for one employee
   - Foreign Key: `performance_evaluations.employee_id` → `employees.id`

7. **Employees → Performance Evaluations (as Evaluator)**
   - One employee (manager/HR) can conduct many evaluations
   - Each evaluation is conducted by one evaluator
   - Foreign Key: `performance_evaluations.evaluator_id` → `employees.id`

### Self-Referencing Relationship:

1. **Departments → Employees (Department Head)**
   - One department can have one head employee (manager)
   - One employee can be head of one department
   - Foreign Key: `departments.head_employee_id` → `employees.id`

## Database Constraints and Indexes

### Primary Keys:
- All tables have auto-incrementing `id` as primary key

### Unique Constraints:
- `employees.employee_number` - UNIQUE
- `employees.email` - UNIQUE
- `departments.name` - UNIQUE

### Foreign Key Constraints:
- All foreign keys have CASCADE on UPDATE and RESTRICT on DELETE
- This ensures data integrity while preventing accidental data loss

### Indexes:
- Index on `employees.department_id` for faster department queries
- Index on `employees.position_id` for faster position queries
- Index on `attendance.employee_id` and `attendance.date` for faster attendance queries
- Index on `salaries.employee_id` and `salaries.pay_period_start` for faster salary queries
- Index on `performance_evaluations.employee_id` for faster evaluation queries

## Business Rules

1. **Employee Status**: Only active employees can have new attendance, salary, or performance records
2. **Salary Periods**: Salary periods cannot overlap for the same employee
3. **Attendance**: Only one attendance record per employee per date
4. **Performance Evaluations**: Evaluators must be active employees
5. **Department Heads**: Department head must be an employee in the same department
6. **Position Salary Range**: Employee salary should fall within position's min/max range

## Data Validation Rules

1. **Email Format**: Valid email format required
2. **Phone Format**: Valid phone number format
3. **Date Validation**: Hire date cannot be in the future
4. **Salary Validation**: All salary amounts must be positive
5. **Rating Validation**: Performance ratings must be between 1-5
6. **Time Validation**: Check-out time must be after check-in time

This ERD provides a comprehensive foundation for an employee management system with proper relationships, constraints, and business rules to ensure data integrity and system reliability.