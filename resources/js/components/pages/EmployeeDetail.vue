<template>
  <div class="px-4 py-6 sm:px-0">
    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <!-- Employee Details -->
    <div v-else-if="employee">
      <!-- Header -->
      <div class="mb-8">
        <div class="flex items-center justify-between">
          <div class="flex items-center">
            <button
              @click="$router.go(-1)"
              class="mr-4 p-2 text-gray-400 hover:text-gray-600"
            >
              <ArrowLeftIcon class="h-5 w-5" />
            </button>
            <div>
              <h1 class="text-3xl font-bold text-gray-900">
                {{ employee.first_name }} {{ employee.last_name }}
              </h1>
              <p class="mt-1 text-gray-600">
                {{ employee.position?.title }} • {{ employee.department?.name }}
              </p>
            </div>
          </div>
          <div class="flex items-center space-x-3">
            <span
              class="inline-flex px-3 py-1 text-sm font-semibold rounded-full"
              :class="getStatusColor(employee.status)"
            >
              {{ capitalize(employee.status) }}
            </span>
            <button
              @click="editEmployee"
              class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50"
            >
              <PencilIcon class="h-4 w-4 mr-2" />
              Edit
            </button>
          </div>
        </div>
      </div>

      <!-- Employee Information Cards -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Personal Information -->
        <div class="lg:col-span-2">
          <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
              <h3 class="text-lg font-medium text-gray-900">Personal Information</h3>
            </div>
            <div class="px-6 py-4">
              <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                  <dd class="mt-1 text-sm text-gray-900">
                    {{ employee.first_name }} {{ employee.last_name }}
                  </dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Employee ID</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ employee.employee_id }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Email</dt>
                  <dd class="mt-1 text-sm text-gray-900">
                    <a :href="`mailto:${employee.email}`" class="text-blue-600 hover:text-blue-800">
                      {{ employee.email }}
                    </a>
                  </dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Phone</dt>
                  <dd class="mt-1 text-sm text-gray-900">
                    {{ employee.phone || 'Not provided' }}
                  </dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Date of Birth</dt>
                  <dd class="mt-1 text-sm text-gray-900">
                    {{ employee.date_of_birth ? formatDate(employee.date_of_birth) : 'Not provided' }}
                  </dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Gender</dt>
                  <dd class="mt-1 text-sm text-gray-900">
                    {{ employee.gender ? capitalize(employee.gender) : 'Not specified' }}
                  </dd>
                </div>
                <div class="sm:col-span-2">
                  <dt class="text-sm font-medium text-gray-500">Address</dt>
                  <dd class="mt-1 text-sm text-gray-900">
                    {{ employee.address || 'Not provided' }}
                  </dd>
                </div>
              </dl>
            </div>
          </div>

          <!-- Employment Information -->
          <div class="mt-6 bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
              <h3 class="text-lg font-medium text-gray-900">Employment Information</h3>
            </div>
            <div class="px-6 py-4">
              <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <dt class="text-sm font-medium text-gray-500">Department</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ employee.department?.name }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Position</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ employee.position?.title }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Hire Date</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ formatDate(employee.hire_date) }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Years of Service</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ calculateYearsOfService(employee.hire_date) }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Status</dt>
                  <dd class="mt-1">
                    <span
                      class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                      :class="getStatusColor(employee.status)"
                    >
                      {{ capitalize(employee.status) }}
                    </span>
                  </dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Current Salary</dt>
                  <dd class="mt-1 text-sm text-gray-900">
                    {{ employee.salary ? formatCurrency(employee.salary) : 'Not set' }}
                  </dd>
                </div>
              </dl>
            </div>
          </div>
        </div>

        <!-- Quick Stats and Actions -->
        <div class="space-y-6">
          <!-- Quick Stats -->
          <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
              <h3 class="text-lg font-medium text-gray-900">Quick Stats</h3>
            </div>
            <div class="px-6 py-4">
              <div class="space-y-4">
                <div class="flex items-center justify-between">
                  <span class="text-sm text-gray-500">This Month Attendance</span>
                  <span class="text-sm font-medium text-gray-900">{{ attendanceStats.thisMonth }}%</span>
                </div>
                <div class="flex items-center justify-between">
                  <span class="text-sm text-gray-500">Total Absences</span>
                  <span class="text-sm font-medium text-gray-900">{{ attendanceStats.totalAbsences }}</span>
                </div>
                <div class="flex items-center justify-between">
                  <span class="text-sm text-gray-500">Performance Rating</span>
                  <span class="text-sm font-medium text-gray-900">{{ performanceRating }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Quick Actions -->
          <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
              <h3 class="text-lg font-medium text-gray-900">Quick Actions</h3>
            </div>
            <div class="px-6 py-4">
              <div class="space-y-3">
                <router-link
                  :to="`/attendance?employee=${employee.id}`"
                  class="flex items-center w-full px-3 py-2 text-sm font-medium text-gray-700 rounded-md hover:bg-gray-100"
                >
                  <ClockIcon class="h-4 w-4 mr-3 text-gray-400" />
                  View Attendance
                </router-link>
                <router-link
                  :to="`/payroll?employee=${employee.id}`"
                  class="flex items-center w-full px-3 py-2 text-sm font-medium text-gray-700 rounded-md hover:bg-gray-100"
                >
                  <CurrencyDollarIcon class="h-4 w-4 mr-3 text-gray-400" />
                  View Payroll
                </router-link>
                <button
                  @click="viewPerformanceHistory"
                  class="flex items-center w-full px-3 py-2 text-sm font-medium text-gray-700 rounded-md hover:bg-gray-100"
                >
                  <ChartBarIcon class="h-4 w-4 mr-3 text-gray-400" />
                  Performance History
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Activity -->
      <div class="mt-8 bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
          <h3 class="text-lg font-medium text-gray-900">Recent Activity</h3>
        </div>
        <div class="px-6 py-4">
          <div v-if="recentActivity.length > 0" class="space-y-4">
            <div
              v-for="activity in recentActivity"
              :key="activity.id"
              class="flex items-start space-x-3"
            >
              <div class="flex-shrink-0">
                <component :is="activity.icon" class="h-5 w-5 text-gray-400" />
              </div>
              <div class="flex-1">
                <p class="text-sm text-gray-900">{{ activity.description }}</p>
                <p class="text-xs text-gray-500">{{ formatDateTime(activity.created_at) }}</p>
              </div>
            </div>
          </div>
          <div v-else class="text-center py-6">
            <p class="text-sm text-gray-500">No recent activity found.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Error State -->
    <div v-else class="text-center py-12">
      <h3 class="text-lg font-medium text-gray-900 mb-2">Employee not found</h3>
      <p class="text-gray-500 mb-4">The employee you're looking for doesn't exist.</p>
      <router-link
        to="/employees"
        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700"
      >
        <ArrowLeftIcon class="h-4 w-4 mr-2" />
        Back to Employees
      </router-link>
    </div>

    <!-- Edit Employee Modal -->
    <EmployeeModal
      :show="showEditModal"
      :employee="employee"
      :departments="departments"
      :positions="positions"
      @close="showEditModal = false"
      @saved="handleEmployeeUpdated"
    />
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import {
  ArrowLeftIcon,
  PencilIcon,
  ClockIcon,
  CurrencyDollarIcon,
  ChartBarIcon
} from '@heroicons/vue/24/outline'
import { employeeAPI, departmentAPI, positionAPI, attendanceAPI } from '@/services/api'
import { formatDate, formatDateTime, formatCurrency, capitalize, getStatusColor } from '@/utils/helpers'
import EmployeeModal from '../modals/EmployeeModal.vue'

export default {
  name: 'EmployeeDetail',
  components: {
    ArrowLeftIcon,
    PencilIcon,
    ClockIcon,
    CurrencyDollarIcon,
    ChartBarIcon,
    EmployeeModal
  },
  setup() {
    const route = useRoute()
    const loading = ref(true)
    const employee = ref(null)
    const departments = ref([])
    const positions = ref([])
    const showEditModal = ref(false)
    
    const attendanceStats = ref({
      thisMonth: 85,
      totalAbsences: 3
    })
    
    const performanceRating = ref('Good')
    const recentActivity = ref([])

    const calculateYearsOfService = (hireDate) => {
      if (!hireDate) return 'N/A'
      
      const today = new Date()
      const hire = new Date(hireDate)
      const years = today.getFullYear() - hire.getFullYear()
      const months = today.getMonth() - hire.getMonth()
      
      if (years === 0) {
        return months === 1 ? '1 month' : `${months} months`
      } else if (years === 1) {
        return '1 year'
      } else {
        return `${years} years`
      }
    }

    const loadEmployee = async () => {
      try {
        loading.value = true
        const response = await employeeAPI.getById(route.params.id)
        employee.value = response.data.data || response.data
        
        // Load attendance stats for this employee
        await loadAttendanceStats()
        await loadRecentActivity()
      } catch (error) {
        console.error('Error loading employee:', error)
        employee.value = null
      } finally {
        loading.value = false
      }
    }

    const loadAttendanceStats = async () => {
      try {
        // This would typically come from a dedicated endpoint
        // For now, we'll use mock data
        attendanceStats.value = {
          thisMonth: Math.floor(Math.random() * 20) + 80, // 80-100%
          totalAbsences: Math.floor(Math.random() * 5) + 1  // 1-5 absences
        }
      } catch (error) {
        console.error('Error loading attendance stats:', error)
      }
    }

    const loadRecentActivity = async () => {
      try {
        // Mock recent activity data
        recentActivity.value = [
          {
            id: 1,
            description: 'Clocked in at 9:15 AM',
            created_at: new Date().toISOString(),
            icon: ClockIcon
          },
          {
            id: 2,
            description: 'Salary updated to $5,500',
            created_at: new Date(Date.now() - 86400000).toISOString(), // Yesterday
            icon: CurrencyDollarIcon
          },
          {
            id: 3,
            description: 'Performance evaluation completed',
            created_at: new Date(Date.now() - 172800000).toISOString(), // 2 days ago
            icon: ChartBarIcon
          }
        ]
      } catch (error) {
        console.error('Error loading recent activity:', error)
      }
    }

    const loadDepartments = async () => {
      try {
        const response = await departmentAPI.getAll()
        departments.value = response.data.data || response.data
      } catch (error) {
        console.error('Error loading departments:', error)
      }
    }

    const loadPositions = async () => {
      try {
        const response = await positionAPI.getAll()
        positions.value = response.data.data || response.data
      } catch (error) {
        console.error('Error loading positions:', error)
      }
    }

    const editEmployee = () => {
      showEditModal.value = true
    }

    const handleEmployeeUpdated = () => {
      showEditModal.value = false
      loadEmployee() // Reload employee data
    }

    const viewPerformanceHistory = () => {
      // Navigate to performance history or show modal
      console.log('View performance history for employee:', employee.value.id)
    }

    onMounted(() => {
      loadEmployee()
      loadDepartments()
      loadPositions()
    })

    return {
      loading,
      employee,
      departments,
      positions,
      showEditModal,
      attendanceStats,
      performanceRating,
      recentActivity,
      calculateYearsOfService,
      editEmployee,
      handleEmployeeUpdated,
      viewPerformanceHistory,
      formatDate,
      formatDateTime,
      formatCurrency,
      capitalize,
      getStatusColor
    }
  }
}
</script>