<template>
  <div class="px-4 py-6 sm:px-0">
    <!-- Page Header -->
    <div class="mb-8 sm:flex sm:items-center sm:justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Employees</h1>
        <p class="mt-2 text-gray-600">Manage your company's employee records</p>
      </div>
      <div class="mt-4 sm:mt-0">
        <button
          @click="showCreateModal = true"
          class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
        >
          <PlusIcon class="-ml-1 mr-2 h-5 w-5" />
          Add Employee
        </button>
      </div>
    </div>

    <!-- Filters and Search -->
    <div class="mb-6 bg-white shadow rounded-lg p-6">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <!-- Search -->
        <div class="md:col-span-2">
          <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
          <input
            id="search"
            v-model="filters.search"
            type="text"
            placeholder="Search employees..."
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
          />
        </div>
        
        <!-- Department Filter -->
        <div>
          <label for="department" class="block text-sm font-medium text-gray-700">Department</label>
          <select
            id="department"
            v-model="filters.department"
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
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Employee List -->
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
      <div v-if="loading" class="text-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
        <p class="mt-4 text-gray-500">Loading employees...</p>
      </div>
      
      <ul v-else-if="filteredEmployees.length > 0" class="divide-y divide-gray-200">
        <li
          v-for="employee in filteredEmployees"
          :key="employee.id"
          class="hover:bg-gray-50"
        >
          <div class="px-4 py-4 sm:px-6">
            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <!-- Avatar -->
                <div class="flex-shrink-0 h-12 w-12">
                  <div class="h-12 w-12 rounded-full bg-blue-500 flex items-center justify-center">
                    <span class="text-white font-medium text-lg">
                      {{ getInitials(employee.first_name, employee.last_name) }}
                    </span>
                  </div>
                </div>
                
                <!-- Employee Info -->
                <div class="ml-4 flex-1">
                  <div class="flex items-center">
                    <p class="text-sm font-medium text-gray-900">
                      {{ employee.first_name }} {{ employee.last_name }}
                    </p>
                    <span
                      class="ml-2 inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                      :class="getStatusColor(employee.status)"
                    >
                      {{ capitalize(employee.status) }}
                    </span>
                  </div>
                  <p class="text-sm text-gray-500">
                    {{ employee.position?.title }} • {{ employee.department?.name }}
                  </p>
                  <p class="text-sm text-gray-500">
                    <span class="font-medium">Employee ID:</span> {{ employee.employee_id }}
                    <span class="ml-4 font-medium">Hired:</span> {{ formatDate(employee.hire_date) }}
                  </p>
                </div>
              </div>
              
              <!-- Actions -->
              <div class="flex items-center space-x-2">
                <router-link
                  :to="`/employees/${employee.id}`"
                  class="text-blue-600 hover:text-blue-900 text-sm font-medium"
                >
                  View
                </router-link>
                <button
                  @click="editEmployee(employee)"
                  class="text-gray-600 hover:text-gray-900 text-sm font-medium"
                >
                  Edit
                </button>
                <button
                  @click="deleteEmployee(employee)"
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
        <UsersIcon class="mx-auto h-12 w-12 text-gray-400" />
        <h3 class="mt-2 text-sm font-medium text-gray-900">No employees found</h3>
        <p class="mt-1 text-sm text-gray-500">Get started by creating a new employee.</p>
        <div class="mt-6">
          <button
            @click="showCreateModal = true"
            class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700"
          >
            <PlusIcon class="-ml-1 mr-2 h-5 w-5" />
            Add Employee
          </button>
        </div>
      </div>
    </div>

    <!-- Create/Edit Employee Modal -->
    <EmployeeModal
      :show="showCreateModal || showEditModal"
      :employee="selectedEmployee"
      :departments="departments"
      :positions="positions"
      @close="closeModal"
      @saved="handleEmployeeSaved"
    />
  </div>
</template>

<script>
import { ref, computed, onMounted, watch } from 'vue'
import { PlusIcon, UsersIcon } from '@heroicons/vue/24/outline'
import { employeeAPI, departmentAPI, positionAPI } from '@/services/api'
import { formatDate, capitalize, getStatusColor } from '@/utils/helpers'
import EmployeeModal from '../modals/EmployeeModal.vue'

export default {
  name: 'Employees',
  components: {
    PlusIcon,
    UsersIcon,
    EmployeeModal
  },
  setup() {
    const loading = ref(true)
    const employees = ref([])
    const departments = ref([])
    const positions = ref([])
    const showCreateModal = ref(false)
    const showEditModal = ref(false)
    const selectedEmployee = ref(null)

    const filters = ref({
      search: '',
      department: '',
      status: ''
    })

    const filteredEmployees = computed(() => {
      let filtered = employees.value

      // Search filter
      if (filters.value.search) {
        const search = filters.value.search.toLowerCase()
        filtered = filtered.filter(employee =>
          `${employee.first_name} ${employee.last_name}`.toLowerCase().includes(search) ||
          employee.employee_id.toLowerCase().includes(search) ||
          employee.email?.toLowerCase().includes(search) ||
          employee.position?.title?.toLowerCase().includes(search) ||
          employee.department?.name?.toLowerCase().includes(search)
        )
      }

      // Department filter
      if (filters.value.department) {
        filtered = filtered.filter(employee => 
          employee.department_id === parseInt(filters.value.department)
        )
      }

      // Status filter
      if (filters.value.status) {
        filtered = filtered.filter(employee => 
          employee.status === filters.value.status
        )
      }

      return filtered
    })

    const getInitials = (firstName, lastName) => {
      return `${firstName?.charAt(0) || ''}${lastName?.charAt(0) || ''}`.toUpperCase()
    }

    const loadEmployees = async () => {
      try {
        loading.value = true
        const response = await employeeAPI.getAll()
        employees.value = response.data.data || response.data
      } catch (error) {
        console.error('Error loading employees:', error)
      } finally {
        loading.value = false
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

    const editEmployee = (employee) => {
      selectedEmployee.value = { ...employee }
      showEditModal.value = true
    }

    const deleteEmployee = async (employee) => {
      if (confirm(`Are you sure you want to delete ${employee.first_name} ${employee.last_name}?`)) {
        try {
          await employeeAPI.delete(employee.id)
          await loadEmployees()
        } catch (error) {
          console.error('Error deleting employee:', error)
          alert('Error deleting employee. Please try again.')
        }
      }
    }

    const closeModal = () => {
      showCreateModal.value = false
      showEditModal.value = false
      selectedEmployee.value = null
    }

    const handleEmployeeSaved = () => {
      closeModal()
      loadEmployees()
    }

    // Watch for filter changes to provide instant feedback
    watch(filters, () => {
      // Filters are reactive and computed property will update automatically
    }, { deep: true })

    onMounted(() => {
      loadEmployees()
      loadDepartments()
      loadPositions()
    })

    return {
      loading,
      employees,
      departments,
      positions,
      filteredEmployees,
      filters,
      showCreateModal,
      showEditModal,
      selectedEmployee,
      getInitials,
      editEmployee,
      deleteEmployee,
      closeModal,
      handleEmployeeSaved,
      formatDate,
      capitalize,
      getStatusColor
    }
  }
}
</script>