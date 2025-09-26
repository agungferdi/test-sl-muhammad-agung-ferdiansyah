<template>
  <div class="px-4 py-6 sm:px-0">
    <!-- Page Header -->
    <div class="mb-8 sm:flex sm:items-center sm:justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Attendance Management</h1>
        <p class="mt-2 text-gray-600">Track employee attendance and manage time records</p>
      </div>
      <div class="mt-4 sm:mt-0 flex space-x-3">
        <button
          @click="showQuickClockIn = true"
          class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50"
        >
          <ClockIcon class="-ml-1 mr-2 h-5 w-5" />
          Quick Clock In/Out
        </button>
        <button
          @click="showAddAttendanceModal = true"
          class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700"
        >
          <PlusIcon class="-ml-1 mr-2 h-5 w-5" />
          Add Record
        </button>
      </div>
    </div>

    <!-- Filters and Date Range -->
    <div class="mb-6 bg-white shadow rounded-lg p-6">
      <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <!-- Date Range -->
        <div>
          <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date</label>
          <input
            id="start_date"
            v-model="filters.start_date"
            type="date"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
          />
        </div>
        <div>
          <label for="end_date" class="block text-sm font-medium text-gray-700">End Date</label>
          <input
            id="end_date"
            v-model="filters.end_date"
            type="date"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
          />
        </div>

        <!-- Employee Filter -->
        <div>
          <label for="employee" class="block text-sm font-medium text-gray-700">Employee</label>
          <select
            id="employee"
            v-model="filters.employee_id"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
          >
            <option value="">All Employees</option>
            <option
              v-for="employee in employees"
              :key="employee.id"
              :value="employee.id"
            >
              {{ employee.first_name }} {{ employee.last_name }}
            </option>
          </select>
        </div>

        <!-- Department Filter -->
        <div>
          <label for="department" class="block text-sm font-medium text-gray-700">Department</label>
          <select
            id="department"
            v-model="filters.department_id"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
          >
            <option value="">All Departments</option>
            <option
              v-for="department in departments"
              :key="department.id"
              :value="department.id"
            >
              {{ department.name }}
            </option>
          </select>
        </div>

        <!-- Status Filter -->
        <div>
          <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
          <select
            id="status"
            v-model="filters.status"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
          >
            <option value="">All Status</option>
            <option value="present">Present</option>
            <option value="absent">Absent</option>
            <option value="late">Late</option>
          </select>
        </div>
      </div>

      <div class="mt-4 flex justify-between items-center">
        <button
          @click="clearFilters"
          class="text-sm text-gray-600 hover:text-gray-800"
        >
          Clear Filters
        </button>
        <button
          @click="applyFilters"
          class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700"
        >
          Apply Filters
        </button>
      </div>
    </div>

    <!-- Attendance Statistics -->
    <div class="mb-8 grid grid-cols-1 md:grid-cols-4 gap-6">
      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <UsersIcon class="h-6 w-6 text-gray-400" />
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">Present Today</dt>
                <dd class="text-lg font-medium text-gray-900">{{ todayStats.present }}</dd>
              </dl>
            </div>
          </div>
        </div>
      </div>

      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <ExclamationTriangleIcon class="h-6 w-6 text-gray-400" />
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">Absent Today</dt>
                <dd class="text-lg font-medium text-gray-900">{{ todayStats.absent }}</dd>
              </dl>
            </div>
          </div>
        </div>
      </div>

      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <ClockIcon class="h-6 w-6 text-gray-400" />
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">Late Arrivals</dt>
                <dd class="text-lg font-medium text-gray-900">{{ todayStats.late }}</dd>
              </dl>
            </div>
          </div>
        </div>
      </div>

      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <ChartBarIcon class="h-6 w-6 text-gray-400" />
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">Attendance Rate</dt>
                <dd class="text-lg font-medium text-gray-900">{{ attendanceRate }}%</dd>
              </dl>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Attendance Records -->
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
      <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
        <div class="flex items-center justify-between">
          <h3 class="text-lg leading-6 font-medium text-gray-900">Attendance Records</h3>
          <span class="text-sm text-gray-500">{{ filteredAttendance.length }} records</span>
        </div>
      </div>

      <div v-if="loading" class="text-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
        <p class="mt-4 text-gray-500">Loading attendance records...</p>
      </div>

      <ul v-else-if="filteredAttendance.length > 0" class="divide-y divide-gray-200">
        <li
          v-for="record in paginatedAttendance"
          :key="record.id"
          class="hover:bg-gray-50"
        >
          <div class="px-4 py-4 sm:px-6">
            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <!-- Employee Avatar -->
                <div class="flex-shrink-0 h-10 w-10">
                  <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                    <span class="text-white text-sm font-medium">
                      {{ getInitials(record.employee?.first_name, record.employee?.last_name) }}
                    </span>
                  </div>
                </div>

                <!-- Attendance Info -->
                <div class="ml-4 flex-1">
                  <div class="flex items-center">
                    <p class="text-sm font-medium text-gray-900">
                      {{ record.employee?.first_name }} {{ record.employee?.last_name }}
                    </p>
                    <span
                      class="ml-2 inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                      :class="getStatusColor(record.status)"
                    >
                      {{ capitalize(record.status) }}
                    </span>
                  </div>
                  <p class="text-sm text-gray-500">
                    {{ record.employee?.department?.name }} • {{ formatDate(record.date) }}
                  </p>
                  <div class="text-sm text-gray-500 flex items-center space-x-4">
                    <span v-if="record.check_in">
                      <strong>In:</strong> {{ formatTime(record.check_in) }}
                    </span>
                    <span v-if="record.check_out">
                      <strong>Out:</strong> {{ formatTime(record.check_out) }}
                    </span>
                    <span v-if="record.hours_worked">
                      <strong>Hours:</strong> {{ record.hours_worked }}h
                    </span>
                  </div>
                </div>
              </div>

              <!-- Actions -->
              <div class="flex items-center space-x-2">
                <button
                  @click="editAttendance(record)"
                  class="text-blue-600 hover:text-blue-900 text-sm font-medium"
                >
                  Edit
                </button>
                <button
                  @click="deleteAttendance(record)"
                  class="text-red-600 hover:text-red-900 text-sm font-medium"
                >
                  Delete
                </button>
              </div>
            </div>
          </div>
        </li>
      </ul>

      <div v-else class="text-center py-12">
        <ClockIcon class="mx-auto h-12 w-12 text-gray-400" />
        <h3 class="mt-2 text-sm font-medium text-gray-900">No attendance records found</h3>
        <p class="mt-1 text-sm text-gray-500">No records match your current filters.</p>
      </div>

      <!-- Pagination -->
      <div v-if="filteredAttendance.length > itemsPerPage" class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
        <div class="flex items-center justify-between">
          <div class="flex-1 flex justify-between sm:hidden">
            <button
              @click="previousPage"
              :disabled="currentPage === 1"
              class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50"
            >
              Previous
            </button>
            <button
              @click="nextPage"
              :disabled="currentPage === totalPages"
              class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50"
            >
              Next
            </button>
          </div>
          <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
              <p class="text-sm text-gray-700">
                Showing
                <span class="font-medium">{{ (currentPage - 1) * itemsPerPage + 1 }}</span>
                to
                <span class="font-medium">{{ Math.min(currentPage * itemsPerPage, filteredAttendance.length) }}</span>
                of
                <span class="font-medium">{{ filteredAttendance.length }}</span>
                results
              </p>
            </div>
            <div>
              <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                <button
                  @click="previousPage"
                  :disabled="currentPage === 1"
                  class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50"
                >
                  Previous
                </button>
                <button
                  @click="nextPage"
                  :disabled="currentPage === totalPages"
                  class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50"
                >
                  Next
                </button>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Clock In/Out Modal -->
    <QuickClockModal
      :show="showQuickClockIn"
      :employees="employees"
      @close="showQuickClockIn = false"
      @clocked="handleClockAction"
    />

    <!-- Add/Edit Attendance Modal -->
    <AttendanceModal
      :show="showAddAttendanceModal || showEditAttendanceModal"
      :attendance="selectedAttendance"
      :employees="employees"
      @close="closeAttendanceModal"
      @saved="handleAttendanceSaved"
    />
  </div>
</template>

<script>
import { ref, computed, onMounted, watch } from 'vue'
import {
  PlusIcon,
  ClockIcon,
  UsersIcon,
  ExclamationTriangleIcon,
  ChartBarIcon
} from '@heroicons/vue/24/outline'
import { attendanceAPI, employeeAPI, departmentAPI } from '@/services/api'
import { formatDate, formatTime, capitalize, getStatusColor } from '@/utils/helpers'
import QuickClockModal from '../modals/QuickClockModal.vue'
import AttendanceModal from '../modals/AttendanceModal.vue'

export default {
  name: 'Attendance',
  components: {
    PlusIcon,
    ClockIcon,
    UsersIcon,
    ExclamationTriangleIcon,
    ChartBarIcon,
    QuickClockModal,
    AttendanceModal
  },
  setup() {
    const loading = ref(true)
    const attendance = ref([])
    const employees = ref([])
    const departments = ref([])
    const showQuickClockIn = ref(false)
    const showAddAttendanceModal = ref(false)
    const showEditAttendanceModal = ref(false)
    const selectedAttendance = ref(null)
    
    const currentPage = ref(1)
    const itemsPerPage = ref(20)

    const filters = ref({
      start_date: new Date().toISOString().split('T')[0],
      end_date: new Date().toISOString().split('T')[0],
      employee_id: '',
      department_id: '',
      status: ''
    })

    const todayStats = ref({
      present: 0,
      absent: 0,
      late: 0
    })

    const filteredAttendance = computed(() => {
      let filtered = attendance.value

      // Apply filters
      if (filters.value.start_date) {
        filtered = filtered.filter(record => record.date >= filters.value.start_date)
      }
      if (filters.value.end_date) {
        filtered = filtered.filter(record => record.date <= filters.value.end_date)
      }
      if (filters.value.employee_id) {
        filtered = filtered.filter(record => record.employee_id === parseInt(filters.value.employee_id))
      }
      if (filters.value.department_id) {
        filtered = filtered.filter(record => 
          record.employee?.department_id === parseInt(filters.value.department_id)
        )
      }
      if (filters.value.status) {
        filtered = filtered.filter(record => record.status === filters.value.status)
      }

      return filtered.sort((a, b) => new Date(b.date) - new Date(a.date))
    })

    const paginatedAttendance = computed(() => {
      const start = (currentPage.value - 1) * itemsPerPage.value
      const end = start + itemsPerPage.value
      return filteredAttendance.value.slice(start, end)
    })

    const totalPages = computed(() => {
      return Math.ceil(filteredAttendance.value.length / itemsPerPage.value)
    })

    const attendanceRate = computed(() => {
      if (attendance.value.length === 0) return 0
      const presentCount = attendance.value.filter(record => record.status === 'present').length
      return Math.round((presentCount / attendance.value.length) * 100)
    })

    const getInitials = (firstName, lastName) => {
      return `${firstName?.charAt(0) || ''}${lastName?.charAt(0) || ''}`.toUpperCase()
    }

    const loadAttendance = async () => {
      try {
        loading.value = true
        const response = await attendanceAPI.getAll(filters.value)
        attendance.value = response.data.data || response.data

        // Calculate today's stats
        const today = new Date().toISOString().split('T')[0]
        const todayRecords = attendance.value.filter(record => record.date === today)
        
        todayStats.value = {
          present: todayRecords.filter(r => r.status === 'present').length,
          absent: todayRecords.filter(r => r.status === 'absent').length,
          late: todayRecords.filter(r => r.status === 'late').length
        }
      } catch (error) {
        console.error('Error loading attendance:', error)
      } finally {
        loading.value = false
      }
    }

    const loadEmployees = async () => {
      try {
        const response = await employeeAPI.getAll()
        employees.value = response.data.data || response.data
      } catch (error) {
        console.error('Error loading employees:', error)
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

    const applyFilters = () => {
      currentPage.value = 1
      loadAttendance()
    }

    const clearFilters = () => {
      filters.value = {
        start_date: new Date().toISOString().split('T')[0],
        end_date: new Date().toISOString().split('T')[0],
        employee_id: '',
        department_id: '',
        status: ''
      }
      applyFilters()
    }

    const editAttendance = (record) => {
      selectedAttendance.value = { ...record }
      showEditAttendanceModal.value = true
    }

    const deleteAttendance = async (record) => {
      if (confirm('Are you sure you want to delete this attendance record?')) {
        try {
          await attendanceAPI.delete(record.id)
          await loadAttendance()
        } catch (error) {
          console.error('Error deleting attendance:', error)
          alert('Error deleting attendance record. Please try again.')
        }
      }
    }

    const closeAttendanceModal = () => {
      showAddAttendanceModal.value = false
      showEditAttendanceModal.value = false
      selectedAttendance.value = null
    }

    const handleAttendanceSaved = () => {
      closeAttendanceModal()
      loadAttendance()
    }

    const handleClockAction = () => {
      showQuickClockIn.value = false
      loadAttendance()
    }

    const previousPage = () => {
      if (currentPage.value > 1) {
        currentPage.value--
      }
    }

    const nextPage = () => {
      if (currentPage.value < totalPages.value) {
        currentPage.value++
      }
    }

    // Watch for filter changes
    watch(filters, () => {
      currentPage.value = 1
    }, { deep: true })

    onMounted(() => {
      loadAttendance()
      loadEmployees()
      loadDepartments()
    })

    return {
      loading,
      attendance,
      employees,
      departments,
      filteredAttendance,
      paginatedAttendance,
      filters,
      todayStats,
      attendanceRate,
      currentPage,
      totalPages,
      itemsPerPage,
      showQuickClockIn,
      showAddAttendanceModal,
      showEditAttendanceModal,
      selectedAttendance,
      getInitials,
      applyFilters,
      clearFilters,
      editAttendance,
      deleteAttendance,
      closeAttendanceModal,
      handleAttendanceSaved,
      handleClockAction,
      previousPage,
      nextPage,
      formatDate,
      formatTime,
      capitalize,
      getStatusColor
    }
  }
}
</script>