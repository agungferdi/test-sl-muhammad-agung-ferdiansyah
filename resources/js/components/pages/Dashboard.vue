<template>
  <div class="px-4 py-6 sm:px-0">
    <!-- Page Header -->
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
      <p class="mt-2 text-gray-600">Overview of your employee management system</p>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <!-- Dashboard Content -->
    <div v-else>
      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div
          v-for="stat in stats"
          :key="stat.name"
          class="bg-white overflow-hidden shadow rounded-lg"
        >
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <component :is="stat.icon" class="h-6 w-6 text-gray-400" />
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">{{ stat.name }}</dt>
                  <dd>
                    <div class="text-lg font-medium text-gray-900">{{ stat.value }}</div>
                  </dd>
                </dl>
              </div>
            </div>
          </div>
          <div class="bg-gray-50 px-5 py-3">
            <div class="text-sm">
              <span
                class="font-medium"
                :class="stat.changeType === 'increase' ? 'text-green-600' : 'text-red-600'"
              >
                {{ stat.change }}
              </span>
              <span class="text-gray-500"> from last month</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Charts Section -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Employee by Department Chart -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Employees by Department</h3>
            <div class="mt-5">
              <canvas ref="departmentChart" width="400" height="200"></canvas>
            </div>
          </div>
        </div>

        <!-- Attendance Trends Chart -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Attendance Trends</h3>
            <div class="mt-5">
              <canvas ref="attendanceChart" width="400" height="200"></canvas>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Activity and Quick Actions -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Employees -->
        <div class="lg:col-span-2">
          <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
              <div class="flex items-center justify-between">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Recent Employees</h3>
                <router-link
                  to="/employees"
                  class="text-sm font-medium text-blue-600 hover:text-blue-500"
                >
                  View all
                </router-link>
              </div>
            </div>
            <ul class="divide-y divide-gray-200">
              <li
                v-for="employee in recentEmployees"
                :key="employee.id"
                class="px-4 py-4 sm:px-6 hover:bg-gray-50"
              >
                <div class="flex items-center justify-between">
                  <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                      <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                        <span class="text-white font-medium">
                          {{ getInitials(employee.first_name, employee.last_name) }}
                        </span>
                      </div>
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900">
                        {{ employee.first_name }} {{ employee.last_name }}
                      </div>
                      <div class="text-sm text-gray-500">
                        {{ employee.position?.title }} • {{ employee.department?.name }}
                      </div>
                    </div>
                  </div>
                  <div class="text-sm text-gray-500">
                    {{ formatDate(employee.hire_date) }}
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white shadow rounded-lg">
          <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Quick Actions</h3>
          </div>
          <div class="px-4 py-5 sm:p-6">
            <div class="space-y-4">
              <router-link
                v-for="action in quickActions"
                :key="action.name"
                :to="action.href"
                class="flex items-center p-3 -m-3 rounded-lg hover:bg-gray-50"
              >
                <component :is="action.icon" class="flex-shrink-0 h-6 w-6 text-blue-600" />
                <div class="ml-4">
                  <p class="text-sm font-medium text-gray-900">{{ action.name }}</p>
                  <p class="text-sm text-gray-500">{{ action.description }}</p>
                </div>
              </router-link>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted, nextTick } from 'vue'
import {
  UsersIcon,
  BuildingOfficeIcon,
  ClockIcon,
  CurrencyDollarIcon,
  PlusIcon,
  DocumentTextIcon,
  CalendarIcon
} from '@heroicons/vue/24/outline'
import { Chart, registerables } from 'chart.js'
import { employeeAPI, dashboardAPI } from '@/services/api'
import { formatDate, generateChartColors } from '@/utils/helpers'

Chart.register(...registerables)

export default {
  name: 'Dashboard',
  setup() {
    const loading = ref(true)
    const stats = ref([])
    const recentEmployees = ref([])
    const departmentChart = ref(null)
    const attendanceChart = ref(null)
    let departmentChartInstance = null
    let attendanceChartInstance = null

    const quickActions = [
      {
        name: 'Add Employee',
        description: 'Create a new employee record',
        href: '/employees',
        icon: PlusIcon
      },
      {
        name: 'View Reports',
        description: 'Generate attendance and payroll reports',
        href: '/reports',
        icon: DocumentTextIcon
      },
      {
        name: 'Check Attendance',
        description: 'View today\'s attendance records',
        href: '/attendance',
        icon: CalendarIcon
      }
    ]

    const getInitials = (firstName, lastName) => {
      return `${firstName?.charAt(0) || ''}${lastName?.charAt(0) || ''}`.toUpperCase()
    }

    const loadDashboardData = async () => {
      try {
        loading.value = true

        // Load basic statistics
        const [employeesResponse, departmentsResponse] = await Promise.all([
          employeeAPI.getAll(),
          dashboardAPI.getOverview().catch(() => ({ data: {} }))
        ])

        const employees = employeesResponse.data.data || employeesResponse.data
        const overview = departmentsResponse.data

        // Prepare stats
        stats.value = [
          {
            name: 'Total Employees',
            value: employees.length,
            change: '+4.75%',
            changeType: 'increase',
            icon: UsersIcon
          },
          {
            name: 'Departments',
            value: overview.departments_count || '6',
            change: '+2.02%',
            changeType: 'increase',
            icon: BuildingOfficeIcon
          },
          {
            name: 'Present Today',
            value: overview.present_today || Math.floor(employees.length * 0.85),
            change: '-0.03%',
            changeType: 'decrease',
            icon: ClockIcon
          },
          {
            name: 'Monthly Payroll',
            value: `$${overview.monthly_payroll || '125,000'}`,
            change: '+3.14%',
            changeType: 'increase',
            icon: CurrencyDollarIcon
          }
        ]

        // Get recent employees (latest 5)
        recentEmployees.value = employees
          .sort((a, b) => new Date(b.hire_date) - new Date(a.hire_date))
          .slice(0, 5)

        // Wait for DOM update then create charts
        await nextTick()
        createCharts(employees)

      } catch (error) {
        console.error('Error loading dashboard data:', error)
      } finally {
        loading.value = false
      }
    }

    const createCharts = (employees) => {
      createDepartmentChart(employees)
      createAttendanceChart()
    }

    const createDepartmentChart = (employees) => {
      if (!departmentChart.value) return

      // Group employees by department
      const departmentGroups = employees.reduce((acc, employee) => {
        const deptName = employee.department?.name || 'Unknown'
        acc[deptName] = (acc[deptName] || 0) + 1
        return acc
      }, {})

      const labels = Object.keys(departmentGroups)
      const data = Object.values(departmentGroups)
      const colors = generateChartColors(labels.length)

      if (departmentChartInstance) {
        departmentChartInstance.destroy()
      }

      departmentChartInstance = new Chart(departmentChart.value, {
        type: 'doughnut',
        data: {
          labels: labels,
          datasets: [{
            data: data,
            backgroundColor: colors,
            borderWidth: 2,
            borderColor: '#ffffff'
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              position: 'bottom'
            }
          }
        }
      })
    }

    const createAttendanceChart = () => {
      if (!attendanceChart.value) return

      // Mock attendance data for the last 7 days
      const last7Days = []
      const attendanceData = []
      
      for (let i = 6; i >= 0; i--) {
        const date = new Date()
        date.setDate(date.getDate() - i)
        last7Days.push(date.toLocaleDateString('en-US', { weekday: 'short' }))
        
        // Generate mock attendance percentage (75-95%)
        attendanceData.push(Math.floor(Math.random() * 20) + 75)
      }

      if (attendanceChartInstance) {
        attendanceChartInstance.destroy()
      }

      attendanceChartInstance = new Chart(attendanceChart.value, {
        type: 'line',
        data: {
          labels: last7Days,
          datasets: [{
            label: 'Attendance %',
            data: attendanceData,
            borderColor: '#3B82F6',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          scales: {
            y: {
              beginAtZero: true,
              max: 100,
              ticks: {
                callback: function(value) {
                  return value + '%'
                }
              }
            }
          },
          plugins: {
            legend: {
              display: false
            }
          }
        }
      })
    }

    onMounted(() => {
      loadDashboardData()
    })

    return {
      loading,
      stats,
      recentEmployees,
      departmentChart,
      attendanceChart,
      quickActions,
      getInitials,
      formatDate
    }
  }
}
</script>