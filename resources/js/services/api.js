import axios from 'axios'

// Create axios instance with base configuration
const api = axios.create({
  baseURL: '/api/v1',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
})

// Request interceptor
api.interceptors.request.use(
  (config) => {
    // Add any auth tokens here if needed
    return config
  },
  (error) => {
    return Promise.reject(error)
  }
)

// Response interceptor
api.interceptors.response.use(
  (response) => {
    return response
  },
  (error) => {
    // Handle common errors
    if (error.response?.status === 401) {
      // Handle unauthorized
      console.error('Unauthorized access')
    } else if (error.response?.status === 500) {
      // Handle server errors
      console.error('Server error')
    }
    return Promise.reject(error)
  }
)

// Employee API
export const employeeAPI = {
  // Get all employees with optional filters
  getAll: (params = {}) => api.get('/employees', { params }),
  
  // Get employee by ID
  getById: (id) => api.get(`/employees/${id}`),
  
  // Create new employee
  create: (data) => api.post('/employees', data),
  
  // Update employee
  update: (id, data) => api.put(`/employees/${id}`, data),
  
  // Delete employee
  delete: (id) => api.delete(`/employees/${id}`),
  
  // Get employees by department
  getByDepartment: (departmentId) => api.get(`/employees/department/${departmentId}`),
  
  // Get employees by position
  getByPosition: (positionId) => api.get(`/employees/position/${positionId}`)
}

// Department API
export const departmentAPI = {
  // Get all departments
  getAll: () => api.get('/departments'),
  
  // Get department by ID
  getById: (id) => api.get(`/departments/${id}`),
  
  // Create new department
  create: (data) => api.post('/departments', data),
  
  // Update department
  update: (id, data) => api.put(`/departments/${id}`, data),
  
  // Delete department
  delete: (id) => api.delete(`/departments/${id}`),
  
  // Get department statistics
  getStats: (id) => api.get(`/departments/${id}/stats`)
}

// Position API
export const positionAPI = {
  // Get all positions
  getAll: () => api.get('/positions'),
  
  // Get position by ID
  getById: (id) => api.get(`/positions/${id}`),
  
  // Create new position
  create: (data) => api.post('/positions', data),
  
  // Update position
  update: (id, data) => api.put(`/positions/${id}`, data),
  
  // Delete position
  delete: (id) => api.delete(`/positions/${id}`),
  
  // Get positions by department
  getByDepartment: (departmentId) => api.get(`/positions/department/${departmentId}`)
}

// Attendance API
export const attendanceAPI = {
  // Get all attendance records with optional filters
  getAll: (params = {}) => api.get('/attendance', { params }),
  
  // Get attendance by ID
  getById: (id) => api.get(`/attendance/${id}`),
  
  // Create new attendance record
  create: (data) => api.post('/attendance', data),
  
  // Update attendance record
  update: (id, data) => api.put(`/attendance/${id}`, data),
  
  // Delete attendance record
  delete: (id) => api.delete(`/attendance/${id}`),
  
  // Get attendance by employee
  getByEmployee: (employeeId, params = {}) => api.get(`/attendance/employee/${employeeId}`, { params }),
  
  // Get attendance statistics
  getStats: (params = {}) => api.get('/attendance/stats', { params }),
  
  // Clock in/out
  clockIn: (employeeId) => api.post(`/attendance/clock-in/${employeeId}`),
  clockOut: (employeeId) => api.post(`/attendance/clock-out/${employeeId}`)
}

// Salary API
export const salaryAPI = {
  // Get all salary records with optional filters
  getAll: (params = {}) => api.get('/salaries', { params }),
  
  // Get salary by ID
  getById: (id) => api.get(`/salaries/${id}`),
  
  // Create new salary record
  create: (data) => api.post('/salaries', data),
  
  // Update salary record
  update: (id, data) => api.put(`/salaries/${id}`, data),
  
  // Delete salary record
  delete: (id) => api.delete(`/salaries/${id}`),
  
  // Get salaries by employee
  getByEmployee: (employeeId) => api.get(`/salaries/employee/${employeeId}`),
  
  // Get salary statistics
  getStats: (params = {}) => api.get('/salaries/stats', { params })
}

// Performance Evaluation API
export const performanceAPI = {
  // Get all performance evaluations with optional filters
  getAll: (params = {}) => api.get('/performance-evaluations', { params }),
  
  // Get performance evaluation by ID
  getById: (id) => api.get(`/performance-evaluations/${id}`),
  
  // Create new performance evaluation
  create: (data) => api.post('/performance-evaluations', data),
  
  // Update performance evaluation
  update: (id, data) => api.put(`/performance-evaluations/${id}`, data),
  
  // Delete performance evaluation
  delete: (id) => api.delete(`/performance-evaluations/${id}`),
  
  // Get evaluations by employee
  getByEmployee: (employeeId) => api.get(`/performance-evaluations/employee/${employeeId}`)
}

// Dashboard/Statistics API
export const dashboardAPI = {
  // Get dashboard overview statistics
  getOverview: () => api.get('/dashboard/overview'),
  
  // Get employee statistics
  getEmployeeStats: () => api.get('/dashboard/employee-stats'),
  
  // Get attendance statistics
  getAttendanceStats: (params = {}) => api.get('/dashboard/attendance-stats', { params }),
  
  // Get salary statistics
  getSalaryStats: (params = {}) => api.get('/dashboard/salary-stats', { params }),
  
  // Get department statistics
  getDepartmentStats: () => api.get('/dashboard/department-stats')
}

export default api