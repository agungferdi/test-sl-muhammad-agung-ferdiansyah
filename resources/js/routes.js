import Dashboard from './components/pages/Dashboard.vue'
import Employees from './components/pages/Employees.vue'
import EmployeeDetail from './components/pages/EmployeeDetail.vue'
import Departments from './components/pages/Departments.vue'
import Attendance from './components/pages/Attendance.vue'
import Payroll from './components/pages/Payroll.vue'
import Reports from './components/pages/Reports.vue'

export const routes = [
  {
    path: '/',
    name: 'Dashboard',
    component: Dashboard
  },
  {
    path: '/employees',
    name: 'Employees',
    component: Employees
  },
  {
    path: '/employees/:id',
    name: 'EmployeeDetail',
    component: EmployeeDetail,
    props: true
  },
  {
    path: '/departments',
    name: 'Departments',
    component: Departments
  },
  {
    path: '/attendance',
    name: 'Attendance',
    component: Attendance
  },
  {
    path: '/payroll',
    name: 'Payroll',
    component: Payroll
  },
  {
    path: '/reports',
    name: 'Reports',
    component: Reports
  }
]