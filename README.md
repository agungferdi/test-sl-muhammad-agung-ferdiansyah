# Employee Data Management System - Laravel API

A comprehensive Employee Data Management System built with Laravel featuring complete CRUD operations, RESTful API endpoints, and professional database design.

## 🚀 Features

### Core Functionality
- **Employee Management**: Complete employee lifecycle management
- **Department Management**: Organizational structure management
- **Position Management**: Job roles and salary ranges
- **Attendance Tracking**: Daily attendance with check-in/check-out
- **Payroll Management**: Salary processing and payment tracking
- **Performance Evaluations**: Employee performance review system

### Technical Features
- **RESTful API**: Well-structured API endpoints
- **Database Relations**: Proper foreign key relationships
- **Data Validation**: Comprehensive request validation
- **Auto-calculations**: Automatic salary and attendance calculations
- **Sample Data**: Pre-populated with realistic test data
- **Professional ERD**: Complete Entity Relationship Diagram

## 📋 Requirements

- PHP 8.1+
- Composer
- SQLite (default) or MySQL/PostgreSQL
- Laravel 12.x

## 🛠️ Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd laravel-data-pegawai
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database setup**
   ```bash
   # The project uses SQLite by default (already configured)
   php artisan migrate:fresh --seed
   ```

5. **Start the development server**
   ```bash
   php artisan serve
   ```

The API will be available at `http://localhost:8000/api/v1`

## 📊 Database Schema

### Tables Overview
- **departments**: Organizational departments
- **positions**: Job positions within departments
- **employees**: Employee master data
- **attendance**: Daily attendance records
- **salaries**: Payroll and salary information
- **performance_evaluations**: Employee performance reviews

See `ERD.md` and `ERD-Visual.md` for detailed database design.

## 🔧 API Endpoints

### Base URL: `/api/v1`

### Departments
```http
GET    /departments                    # List all departments
POST   /departments                    # Create new department
GET    /departments/{id}               # Get department details
PUT    /departments/{id}               # Update department
DELETE /departments/{id}               # Delete department
GET    /departments/{id}/statistics    # Get department statistics
```

### Employees
```http
GET    /employees                      # List all employees
POST   /employees                      # Create new employee
GET    /employees/{id}                 # Get employee details
PUT    /employees/{id}                 # Update employee
DELETE /employees/{id}                 # Terminate employee
GET    /employees/{id}/dashboard       # Get employee dashboard
```

### Attendance & More
- Complete CRUD operations for all entities
- Specialized endpoints for check-in/check-out
- Dashboard and statistics endpoints
- Filtering and pagination support

## 📝 API Usage Examples

### Create Employee
```bash
curl -X POST http://localhost:8000/api/v1/employees \
  -H "Content-Type: application/json" \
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

### Get Dashboard Statistics
```bash
curl -X GET http://localhost:8000/api/v1/dashboard
```

## 🗂️ Sample Data

The system includes comprehensive sample data:
- **6 Departments**: HR, IT, Finance, Marketing, Operations, R&D
- **19 Positions**: Various roles across departments
- **10 Employees**: With complete profiles and relationships
- **200+ Attendance Records**: Last 30 days for all employees
- **30+ Salary Records**: 3 months of payroll data
- **5 Performance Evaluations**: Sample performance reviews

## 🎯 Key Features Implemented

1. **Complete ERD Design**: Professional database relationships
2. **Full CRUD Operations**: All entities with proper validation
3. **Business Logic**: Salary ranges, department consistency, etc.
4. **Auto-calculations**: Hours, overtime, taxes, etc.
5. **RESTful API**: Consistent endpoint design
6. **Sample Data**: Realistic test data for demonstration
7. **Professional Code**: Laravel best practices throughout

## 📚 Documentation

- `ERD.md`: Detailed Entity Relationship Diagram
- `ERD-Visual.md`: Visual ERD with Mermaid diagram
- Database migrations in `database/migrations/`
- Complete API documentation in this README

## 👨‍💻 Job Application Demo

This project demonstrates professional Laravel development skills:
- **Database Design**: Proper ERD and normalized database
- **Laravel Expertise**: Migrations, models, controllers, validation
- **API Development**: RESTful endpoints with proper responses
- **Code Quality**: Clean, well-documented, maintainable code
- **Business Logic**: Real-world employee management requirements

Perfect for showcasing Laravel developer capabilities! 🚀
