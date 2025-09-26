```mermaid
erDiagram
    DEPARTMENTS {
        int id PK
        varchar name UK
        text description
        decimal budget
        int head_employee_id FK
        timestamp created_at
        timestamp updated_at
    }
    
    POSITIONS {
        int id PK
        varchar title
        text description
        int department_id FK
        decimal min_salary
        decimal max_salary
        timestamp created_at
        timestamp updated_at
    }
    
    EMPLOYEES {
        int id PK
        varchar employee_number UK
        varchar first_name
        varchar last_name
        varchar email UK
        varchar phone
        date date_of_birth
        date hire_date
        int department_id FK
        int position_id FK
        decimal salary
        enum status
        text address
        varchar emergency_contact
        varchar emergency_phone
        timestamp created_at
        timestamp updated_at
    }
    
    ATTENDANCE {
        int id PK
        int employee_id FK
        date date
        time check_in
        time check_out
        time break_start
        time break_end
        decimal total_hours
        decimal overtime_hours
        enum status
        text notes
        timestamp created_at
        timestamp updated_at
    }
    
    SALARIES {
        int id PK
        int employee_id FK
        date pay_period_start
        date pay_period_end
        decimal basic_salary
        decimal overtime_pay
        decimal bonus
        decimal deductions
        decimal gross_salary
        decimal tax
        decimal net_salary
        date payment_date
        enum payment_method
        enum status
        timestamp created_at
        timestamp updated_at
    }
    
    PERFORMANCE_EVALUATIONS {
        int id PK
        int employee_id FK
        int evaluator_id FK
        date evaluation_period_start
        date evaluation_period_end
        decimal overall_rating
        decimal technical_skills
        decimal communication_skills
        decimal teamwork
        decimal leadership
        decimal punctuality
        text goals_achieved
        text areas_for_improvement
        text comments
        enum status
        timestamp created_at
        timestamp updated_at
    }

    %% Relationships
    DEPARTMENTS ||--o{ EMPLOYEES : "has many"
    DEPARTMENTS ||--o{ POSITIONS : "contains"
    POSITIONS ||--o{ EMPLOYEES : "assigned to"
    EMPLOYEES ||--o{ ATTENDANCE : "records"
    EMPLOYEES ||--o{ SALARIES : "receives"
    EMPLOYEES ||--o{ PERFORMANCE_EVALUATIONS : "evaluated"
    EMPLOYEES ||--o{ PERFORMANCE_EVALUATIONS : "evaluates"
    EMPLOYEES ||--o| DEPARTMENTS : "heads"
```

## ERD Visual Explanation

### Entity Relationships:
1. **DEPARTMENTS** → **EMPLOYEES** (1:N): One department has many employees
2. **DEPARTMENTS** → **POSITIONS** (1:N): One department contains many positions  
3. **POSITIONS** → **EMPLOYEES** (1:N): One position can be held by many employees
4. **EMPLOYEES** → **ATTENDANCE** (1:N): One employee has many attendance records
5. **EMPLOYEES** → **SALARIES** (1:N): One employee receives many salary payments
6. **EMPLOYEES** → **PERFORMANCE_EVALUATIONS** (1:N): One employee has many evaluations
7. **EMPLOYEES** → **PERFORMANCE_EVALUATIONS** (1:N): One employee can evaluate many others
8. **EMPLOYEES** → **DEPARTMENTS** (1:0..1): One employee can head one department (optional)

### Key Features:
- **PK**: Primary Key
- **FK**: Foreign Key  
- **UK**: Unique Key
- Self-referencing relationship for department heads
- Comprehensive tracking of employee lifecycle
- Support for payroll and performance management
- Flexible attendance tracking system