# API Testing Guide

This document provides comprehensive testing examples for the Employee Data Management System API.

## 🚀 Quick Start

1. Start the Laravel server:
```bash
php artisan serve
```

2. The API will be available at: `http://localhost:8000/api/v1`

## 📊 Dashboard Statistics

Get system overview statistics:

```bash
curl -X GET "http://localhost:8000/api/v1/dashboard" \
  -H "Accept: application/json"
```

**Response:**
```json
{
  "success": true,
  "message": "Dashboard statistics retrieved successfully",
  "data": {
    "total_employees": 10,
    "active_employees": 10,
    "total_departments": 6,
    "total_positions": 19,
    "total_attendance_today": 10,
    "pending_salaries": 0,
    "pending_evaluations": 0,
    "average_salary": 89600,
    "recent_hires": 0
  }
}
```

## 👥 Employee Management

### List Employees
```bash
# Get all employees with pagination
curl -X GET "http://localhost:8000/api/v1/employees?per_page=5" \
  -H "Accept: application/json"

# Search employees
curl -X GET "http://localhost:8000/api/v1/employees?search=Sarah" \
  -H "Accept: application/json"

# Filter by department
curl -X GET "http://localhost:8000/api/v1/employees?department_id=1" \
  -H "Accept: application/json"
```

### Create Employee
```bash
curl -X POST "http://localhost:8000/api/v1/employees" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "employee_number": "EMP011",
    "first_name": "John",
    "last_name": "Doe",
    "email": "john.doe@company.com",
    "phone": "+1-555-0121",
    "hire_date": "2025-01-15",
    "department_id": 1,
    "position_id": 2,
    "salary": 75000.00,
    "status": "active"
  }'
```

### Get Employee Details
```bash
curl -X GET "http://localhost:8000/api/v1/employees/1" \
  -H "Accept: application/json"
```

### Update Employee
```bash
curl -X PUT "http://localhost:8000/api/v1/employees/1" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "employee_number": "EMP001",
    "first_name": "Sarah",
    "last_name": "Johnson",
    "email": "sarah.johnson@company.com",
    "phone": "+1-555-0101",
    "hire_date": "2020-01-15",
    "department_id": 1,
    "position_id": 1,
    "salary": 110000.00,
    "status": "active"
  }'
```

## 🏢 Department Management

### List Departments
```bash
curl -X GET "http://localhost:8000/api/v1/departments" \
  -H "Accept: application/json"
```

### Create Department
```bash
curl -X POST "http://localhost:8000/api/v1/departments" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Quality Assurance",
    "description": "Ensures product quality and compliance",
    "budget": 600000.00
  }'
```

### Get Department Statistics
```bash
curl -X GET "http://localhost:8000/api/v1/departments/1/statistics" \
  -H "Accept: application/json"
```

### Get Department Employees
```bash
curl -X GET "http://localhost:8000/api/v1/departments/1/employees" \
  -H "Accept: application/json"
```

## 💼 Position Management

### List Positions
```bash
# All positions
curl -X GET "http://localhost:8000/api/v1/positions" \
  -H "Accept: application/json"

# Filter by department
curl -X GET "http://localhost:8000/api/v1/positions?department_id=2" \
  -H "Accept: application/json"
```

### Create Position
```bash
curl -X POST "http://localhost:8000/api/v1/positions" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "title": "QA Engineer",
    "description": "Performs quality assurance testing",
    "department_id": 2,
    "min_salary": 55000.00,
    "max_salary": 75000.00
  }'
```

## ⏰ Attendance Management

### List Attendance Records
```bash
# All attendance records
curl -X GET "http://localhost:8000/api/v1/attendance" \
  -H "Accept: application/json"

# Filter by employee
curl -X GET "http://localhost:8000/api/v1/attendance?employee_id=1" \
  -H "Accept: application/json"

# Filter by date range
curl -X GET "http://localhost:8000/api/v1/attendance?date_from=2025-09-01&date_to=2025-09-30" \
  -H "Accept: application/json"
```

### Employee Check-in
```bash
curl -X POST "http://localhost:8000/api/v1/attendance/check-in" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "employee_id": 1,
    "check_in": "09:00"
  }'
```

### Employee Check-out
```bash
curl -X POST "http://localhost:8000/api/v1/attendance/check-out" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "employee_id": 1,
    "check_out": "17:30"
  }'
```

### Create Attendance Record
```bash
curl -X POST "http://localhost:8000/api/v1/attendance" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "employee_id": 1,
    "date": "2025-09-26",
    "check_in": "09:00",
    "check_out": "17:30",
    "status": "present"
  }'
```

### Get Employee Monthly Attendance
```bash
curl -X GET "http://localhost:8000/api/v1/employees/1/attendance?month=9&year=2025" \
  -H "Accept: application/json"
```

## 💰 Salary Management

### List Salary Records
```bash
# All salary records
curl -X GET "http://localhost:8000/api/v1/salaries" \
  -H "Accept: application/json"

# Filter by employee
curl -X GET "http://localhost:8000/api/v1/salaries?employee_id=1" \
  -H "Accept: application/json"

# Filter by status
curl -X GET "http://localhost:8000/api/v1/salaries?status=pending" \
  -H "Accept: application/json"
```

### Create Salary Record
```bash
curl -X POST "http://localhost:8000/api/v1/salaries" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "employee_id": 1,
    "pay_period_start": "2025-10-01",
    "pay_period_end": "2025-10-31",
    "basic_salary": 105000.00,
    "overtime_pay": 500.00,
    "bonus": 1000.00,
    "deductions": 100.00,
    "payment_method": "bank_transfer",
    "status": "pending"
  }'
```

### Mark Salary as Paid
```bash
curl -X PATCH "http://localhost:8000/api/v1/salaries/1/mark-as-paid" \
  -H "Accept: application/json"
```

## 📊 Performance Evaluations

### List Performance Evaluations
```bash
# All evaluations
curl -X GET "http://localhost:8000/api/v1/performance-evaluations" \
  -H "Accept: application/json"

# Filter by employee
curl -X GET "http://localhost:8000/api/v1/performance-evaluations?employee_id=2" \
  -H "Accept: application/json"
```

### Create Performance Evaluation
```bash
curl -X POST "http://localhost:8000/api/v1/performance-evaluations" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "employee_id": 2,
    "evaluator_id": 1,
    "evaluation_period_start": "2025-07-01",
    "evaluation_period_end": "2025-09-30",
    "technical_skills": 4.2,
    "communication_skills": 4.0,
    "teamwork": 4.5,
    "leadership": 3.8,
    "punctuality": 4.7,
    "goals_achieved": "Successfully completed all quarterly objectives",
    "areas_for_improvement": "Continue developing leadership skills",
    "comments": "Excellent performance overall",
    "status": "completed"
  }'
```

### Approve Performance Evaluation
```bash
curl -X PATCH "http://localhost:8000/api/v1/performance-evaluations/1/approve" \
  -H "Accept: application/json"
```

## 🔍 Advanced Queries

### Employee Dashboard
```bash
curl -X GET "http://localhost:8000/api/v1/employees/1/dashboard" \
  -H "Accept: application/json"
```

### Employee Salary History
```bash
curl -X GET "http://localhost:8000/api/v1/employees/1/salaries" \
  -H "Accept: application/json"
```

### Employee Evaluations
```bash
curl -X GET "http://localhost:8000/api/v1/employees/1/evaluations" \
  -H "Accept: application/json"
```

## 📋 Response Format

All API responses follow this consistent format:

### Success Response
```json
{
  "success": true,
  "message": "Operation completed successfully",
  "data": {
    // Response data here
  }
}
```

### Error Response
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "field_name": ["Error message"]
  }
}
```

### Paginated Response
```json
{
  "success": true,
  "message": "Data retrieved successfully",
  "data": {
    "current_page": 1,
    "data": [...],
    "first_page_url": "...",
    "from": 1,
    "last_page": 2,
    "last_page_url": "...",
    "links": [...],
    "next_page_url": "...",
    "path": "...",
    "per_page": 15,
    "prev_page_url": null,
    "to": 15,
    "total": 20
  }
}
```

## 🧪 Testing Workflow

1. **Start with Dashboard**: Check system statistics
2. **Create Department**: Add a new department
3. **Create Position**: Add positions to the department
4. **Create Employee**: Add employees to positions
5. **Record Attendance**: Test check-in/check-out
6. **Process Salary**: Create and mark salary as paid
7. **Create Evaluation**: Add performance evaluation
8. **Test Relationships**: Verify data relationships work

## ⚡ Performance Tips

- Use pagination (`per_page` parameter) for large datasets
- Filter data using query parameters to reduce response size
- Use specific endpoints for related data (e.g., `/departments/1/employees`)
- Cache frequently requested data on the client side

## 🔐 Authentication

Currently, the API doesn't require authentication for testing purposes. In production, you would add authentication middleware to protect the endpoints.

---

**All endpoints are fully functional and return proper JSON responses with comprehensive data relationships!**