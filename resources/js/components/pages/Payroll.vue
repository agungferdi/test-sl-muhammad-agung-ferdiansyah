<template>
  <div class="px-4 py-6 sm:px-0">
    <!-- Page Header -->
    <div class="mb-8 sm:flex sm:items-center sm:justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Payroll Management</h1>
        <p class="mt-2 text-gray-600">Manage employee salaries and payment records</p>
      </div>
      <div class="mt-4 sm:mt-0">
        <button
          @click="showAddSalaryModal = true"
          class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700"
        >
          <PlusIcon class="-ml-1 mr-2 h-5 w-5" />
          Add Salary Record
        </button>
      </div>
    </div>

    <!-- Payroll Summary Cards -->
    <div class="mb-8 grid grid-cols-1 md:grid-cols-4 gap-6">
      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <CurrencyDollarIcon class="h-6 w-6 text-gray-400" />
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">Total Payroll</dt>
                <dd class="text-lg font-medium text-gray-900">{{ formatCurrency(totalPayroll) }}</dd>
              </dl>
            </div>
          </div>
        </div>
      </div>

      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <UsersIcon class="h-6 w-6 text-gray-400" />
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">Employees Paid</dt>
                <dd class="text-lg font-medium text-gray-900">{{ uniqueEmployees }}</dd>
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
                <dt class="text-sm font-medium text-gray-500 truncate">Average Salary</dt>
                <dd class="text-lg font-medium text-gray-900">{{ formatCurrency(averageSalary) }}</dd>
              </dl>
            </div>
          </div>
        </div>
      </div>

      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <CalendarIcon class="h-6 w-6 text-gray-400" />
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">This Month</dt>
                <dd class="text-lg font-medium text-gray-900">{{ formatCurrency(thisMonthPayroll) }}</dd>
              </dl>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Filters -->
    <div class="mb-6 bg-white shadow rounded-lg p-6">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700">Employee</label>
          <select
            v-model="filters.employee_id"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
          >
            <option value="">All Employees</option>
            <option v-for="employee in employees" :key="employee.id" :value="employee.id">
              {{ employee.first_name }} {{ employee.last_name }}
            </option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Department</label>
          <select
            v-model="filters.department_id"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
          >
            <option value="">All Departments</option>
            <option v-for="department in departments" :key="department.id" :value="department.id">
              {{ department.name }}
            </option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Pay Period</label>
          <input
            v-model="filters.pay_period"
            type="month"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
          />
        </div>

        <div class="flex items-end">
          <button
            @click="applyFilters"
            class="w-full px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700"
          >
            Apply Filters
          </button>
        </div>
      </div>
    </div>

    <!-- Salary Records -->
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
      <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
        <h3 class="text-lg leading-6 font-medium text-gray-900">Salary Records</h3>
      </div>

      <div v-if="loading" class="text-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
        <p class="mt-4 text-gray-500">Loading salary records...</p>
      </div>

      <ul v-else-if="filteredSalaries.length > 0" class="divide-y divide-gray-200">
        <li v-for="salary in filteredSalaries" :key="salary.id" class="hover:bg-gray-50">
          <div class="px-4 py-4 sm:px-6">
            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <div class="flex-shrink-0 h-10 w-10">
                  <div class="h-10 w-10 rounded-full bg-green-500 flex items-center justify-center">
                    <span class="text-white text-sm font-medium">
                      {{ getInitials(salary.employee?.first_name, salary.employee?.last_name) }}
                    </span>
                  </div>
                </div>
                <div class="ml-4 flex-1">
                  <div class="flex items-center">
                    <p class="text-sm font-medium text-gray-900">
                      {{ salary.employee?.first_name }} {{ salary.employee?.last_name }}
                    </p>
                  </div>
                  <p class="text-sm text-gray-500">
                    {{ salary.employee?.department?.name }} • {{ salary.pay_period }}
                  </p>
                  <div class="text-sm text-gray-500">
                    <span><strong>Base:</strong> {{ formatCurrency(salary.base_salary) }}</span>
                    <span v-if="salary.overtime_hours" class="ml-4">
                      <strong>Overtime:</strong> {{ salary.overtime_hours }}h ({{ formatCurrency(salary.overtime_pay) }})
                    </span>
                  </div>
                </div>
              </div>
              <div class="text-right">
                <div class="text-lg font-medium text-gray-900">
                  {{ formatCurrency(salary.total_salary) }}
                </div>
                <div class="text-sm text-gray-500">
                  {{ formatDate(salary.pay_date) }}
                </div>
                <div class="flex space-x-2 mt-2">
                  <button
                    @click="editSalary(salary)"
                    class="text-blue-600 hover:text-blue-900 text-sm font-medium"
                  >
                    Edit
                  </button>
                  <button
                    @click="deleteSalary(salary)"
                    class="text-red-600 hover:text-red-900 text-sm font-medium"
                  >
                    Delete
                  </button>
                </div>
              </div>
            </div>
          </div>
        </li>
      </ul>

      <div v-else class="text-center py-12">
        <CurrencyDollarIcon class="mx-auto h-12 w-12 text-gray-400" />
        <h3 class="mt-2 text-sm font-medium text-gray-900">No salary records found</h3>
        <p class="mt-1 text-sm text-gray-500">No records match your current filters.</p>
      </div>
    </div>

    <!-- Add/Edit Salary Modal placeholder -->
    <div v-if="showAddSalaryModal || showEditSalaryModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white p-6 rounded-lg">
        <h3 class="text-lg font-medium mb-4">{{ selectedSalary ? 'Edit' : 'Add' }} Salary Record</h3>
        <p class="text-gray-600">Salary modal functionality will be implemented here.</p>
        <div class="mt-4 flex justify-end space-x-3">
          <button
            @click="closeSalaryModal"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50"
          >
            Cancel
          </button>
          <button
            @click="closeSalaryModal"
            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700"
          >
            Save
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import {
  PlusIcon,
  CurrencyDollarIcon,
  UsersIcon,
  ChartBarIcon,
  CalendarIcon
} from '@heroicons/vue/24/outline'
import { salaryAPI, employeeAPI, departmentAPI } from '@/services/api'
import { formatCurrency, formatDate } from '@/utils/helpers'

export default {
  name: 'Payroll',
  components: {
    PlusIcon,
    CurrencyDollarIcon,
    UsersIcon,
    ChartBarIcon,
    CalendarIcon
  },
  setup() {
    const loading = ref(true)
    const salaries = ref([])
    const employees = ref([])
    const departments = ref([])
    const showAddSalaryModal = ref(false)
    const showEditSalaryModal = ref(false)
    const selectedSalary = ref(null)

    const filters = ref({
      employee_id: '',
      department_id: '',
      pay_period: ''
    })

    const filteredSalaries = computed(() => {
      let filtered = salaries.value

      if (filters.value.employee_id) {
        filtered = filtered.filter(salary => salary.employee_id === parseInt(filters.value.employee_id))
      }

      if (filters.value.department_id) {
        filtered = filtered.filter(salary => 
          salary.employee?.department_id === parseInt(filters.value.department_id)
        )
      }

      if (filters.value.pay_period) {
        filtered = filtered.filter(salary => 
          salary.pay_period.startsWith(filters.value.pay_period)
        )
      }

      return filtered.sort((a, b) => new Date(b.pay_date) - new Date(a.pay_date))
    })

    const totalPayroll = computed(() => {
      return filteredSalaries.value.reduce((total, salary) => total + parseFloat(salary.total_salary || 0), 0)
    })

    const uniqueEmployees = computed(() => {
      const employeeIds = new Set(filteredSalaries.value.map(salary => salary.employee_id))
      return employeeIds.size
    })

    const averageSalary = computed(() => {
      if (filteredSalaries.value.length === 0) return 0
      return totalPayroll.value / filteredSalaries.value.length
    })

    const thisMonthPayroll = computed(() => {
      const currentMonth = new Date().toISOString().substring(0, 7)
      return salaries.value
        .filter(salary => salary.pay_period.startsWith(currentMonth))
        .reduce((total, salary) => total + parseFloat(salary.total_salary || 0), 0)
    })

    const getInitials = (firstName, lastName) => {
      return `${firstName?.charAt(0) || ''}${lastName?.charAt(0) || ''}`.toUpperCase()
    }

    const loadSalaries = async () => {
      try {
        loading.value = true
        const response = await salaryAPI.getAll()
        salaries.value = response.data.data || response.data
      } catch (error) {
        console.error('Error loading salaries:', error)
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
      // Filters are reactive, so this will automatically update the computed property
    }

    const editSalary = (salary) => {
      selectedSalary.value = { ...salary }
      showEditSalaryModal.value = true
    }

    const deleteSalary = async (salary) => {
      if (confirm('Are you sure you want to delete this salary record?')) {
        try {
          await salaryAPI.delete(salary.id)
          await loadSalaries()
        } catch (error) {
          console.error('Error deleting salary:', error)
          alert('Error deleting salary record. Please try again.')
        }
      }
    }

    const closeSalaryModal = () => {
      showAddSalaryModal.value = false
      showEditSalaryModal.value = false
      selectedSalary.value = null
    }

    onMounted(() => {
      loadSalaries()
      loadEmployees()
      loadDepartments()
    })

    return {
      loading,
      salaries,
      employees,
      departments,
      filteredSalaries,
      filters,
      totalPayroll,
      uniqueEmployees,
      averageSalary,
      thisMonthPayroll,
      showAddSalaryModal,
      showEditSalaryModal,
      selectedSalary,
      getInitials,
      applyFilters,
      editSalary,
      deleteSalary,
      closeSalaryModal,
      formatCurrency,
      formatDate
    }
  }
}
</script>