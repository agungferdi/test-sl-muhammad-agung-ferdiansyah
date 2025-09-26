<template>
  <div class="px-4 py-6 sm:px-0">
    <!-- Page Header -->
    <div class="mb-8 sm:flex sm:items-center sm:justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Departments</h1>
        <p class="mt-2 text-gray-600">Manage company departments and organizational structure</p>
      </div>
      <div class="mt-4 sm:mt-0">
        <button
          @click="showCreateModal = true"
          class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
        >
          <PlusIcon class="-ml-1 mr-2 h-5 w-5" />
          Add Department
        </button>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="text-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
      <p class="mt-4 text-gray-500">Loading departments...</p>
    </div>

    <!-- Departments Grid -->
    <div v-else-if="departments.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div
        v-for="department in departments"
        :key="department.id"
        class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-200"
      >
        <!-- Department Header -->
        <div class="p-6 border-b border-gray-200">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="text-lg font-semibold text-gray-900">{{ department.name }}</h3>
              <p class="text-sm text-gray-600">{{ department.code }}</p>
            </div>
            <div class="flex items-center space-x-2">
              <button
                @click="editDepartment(department)"
                class="text-gray-400 hover:text-gray-600"
                title="Edit Department"
              >
                <PencilIcon class="h-5 w-5" />
              </button>
              <button
                @click="deleteDepartment(department)"
                class="text-gray-400 hover:text-red-600"
                title="Delete Department"
              >
                <TrashIcon class="h-5 w-5" />
              </button>
            </div>
          </div>
        </div>

        <!-- Department Stats -->
        <div class="p-6">
          <div class="grid grid-cols-2 gap-4 mb-4">
            <div class="text-center">
              <div class="text-2xl font-bold text-blue-600">{{ department.employees_count || 0 }}</div>
              <div class="text-sm text-gray-500">Employees</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold text-green-600">{{ department.positions_count || 0 }}</div>
              <div class="text-sm text-gray-500">Positions</div>
            </div>
          </div>

          <div class="mb-4">
            <p class="text-sm text-gray-600 line-clamp-3">
              {{ department.description || 'No description available' }}
            </p>
          </div>

          <!-- Department Actions -->
          <div class="flex space-x-2">
            <router-link
              :to="`/employees?department=${department.id}`"
              class="flex-1 bg-blue-50 text-blue-700 px-3 py-2 rounded-md text-sm font-medium text-center hover:bg-blue-100"
            >
              View Employees
            </router-link>
            <button
              @click="viewDepartmentDetails(department)"
              class="flex-1 bg-gray-50 text-gray-700 px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-100"
            >
              Details
            </button>
          </div>
        </div>

        <!-- Department Manager (if available) -->
        <div v-if="department.manager" class="px-6 py-3 bg-gray-50 border-t border-gray-200">
          <div class="flex items-center">
            <div class="flex-shrink-0 h-8 w-8">
              <div class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center">
                <span class="text-white text-xs font-medium">
                  {{ getInitials(department.manager.first_name, department.manager.last_name) }}
                </span>
              </div>
            </div>
            <div class="ml-3">
              <p class="text-sm font-medium text-gray-900">
                {{ department.manager.first_name }} {{ department.manager.last_name }}
              </p>
              <p class="text-xs text-gray-500">Department Manager</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="text-center py-12">
      <BuildingOfficeIcon class="mx-auto h-12 w-12 text-gray-400" />
      <h3 class="mt-2 text-sm font-medium text-gray-900">No departments found</h3>
      <p class="mt-1 text-sm text-gray-500">Get started by creating your first department.</p>
      <div class="mt-6">
        <button
          @click="showCreateModal = true"
          class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700"
        >
          <PlusIcon class="-ml-1 mr-2 h-5 w-5" />
          Add Department
        </button>
      </div>
    </div>

    <!-- Department Statistics Summary -->
    <div v-if="departments.length > 0" class="mt-12 bg-white rounded-lg shadow">
      <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-medium text-gray-900">Department Overview</h3>
      </div>
      <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
          <div class="text-center">
            <div class="text-3xl font-bold text-blue-600">{{ totalStats.departments }}</div>
            <div class="text-sm text-gray-500">Total Departments</div>
          </div>
          <div class="text-center">
            <div class="text-3xl font-bold text-green-600">{{ totalStats.employees }}</div>
            <div class="text-sm text-gray-500">Total Employees</div>
          </div>
          <div class="text-center">
            <div class="text-3xl font-bold text-purple-600">{{ totalStats.positions }}</div>
            <div class="text-sm text-gray-500">Total Positions</div>
          </div>
          <div class="text-center">
            <div class="text-3xl font-bold text-orange-600">{{ averageEmployeesPerDept }}</div>
            <div class="text-sm text-gray-500">Avg Employees/Dept</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Create/Edit Department Modal -->
    <DepartmentModal
      :show="showCreateModal || showEditModal"
      :department="selectedDepartment"
      @close="closeModal"
      @saved="handleDepartmentSaved"
    />

    <!-- Department Details Modal -->
    <DepartmentDetailsModal
      :show="showDetailsModal"
      :department="selectedDepartment"
      @close="showDetailsModal = false"
    />
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import {
  PlusIcon,
  BuildingOfficeIcon,
  PencilIcon,
  TrashIcon
} from '@heroicons/vue/24/outline'
import { departmentAPI, employeeAPI } from '@/services/api'
import DepartmentModal from '../modals/DepartmentModal.vue'
import DepartmentDetailsModal from '../modals/DepartmentDetailsModal.vue'

export default {
  name: 'Departments',
  components: {
    PlusIcon,
    BuildingOfficeIcon,
    PencilIcon,
    TrashIcon,
    DepartmentModal,
    DepartmentDetailsModal
  },
  setup() {
    const loading = ref(true)
    const departments = ref([])
    const showCreateModal = ref(false)
    const showEditModal = ref(false)
    const showDetailsModal = ref(false)
    const selectedDepartment = ref(null)

    const totalStats = computed(() => {
      return {
        departments: departments.value.length,
        employees: departments.value.reduce((total, dept) => total + (dept.employees_count || 0), 0),
        positions: departments.value.reduce((total, dept) => total + (dept.positions_count || 0), 0)
      }
    })

    const averageEmployeesPerDept = computed(() => {
      if (departments.value.length === 0) return 0
      return Math.round(totalStats.value.employees / totalStats.value.departments)
    })

    const getInitials = (firstName, lastName) => {
      return `${firstName?.charAt(0) || ''}${lastName?.charAt(0) || ''}`.toUpperCase()
    }

    const loadDepartments = async () => {
      try {
        loading.value = true
        const response = await departmentAPI.getAll()
        let departmentData = response.data.data || response.data

        // Load employee and position counts for each department
        const departmentsWithCounts = await Promise.all(
          departmentData.map(async (department) => {
            try {
              // Get employees for this department
              const employeesResponse = await employeeAPI.getByDepartment(department.id)
              const employees = employeesResponse.data.data || employeesResponse.data || []
              
              return {
                ...department,
                employees_count: employees.length,
                positions_count: department.positions?.length || 0
              }
            } catch (error) {
              console.error(`Error loading data for department ${department.id}:`, error)
              return {
                ...department,
                employees_count: 0,
                positions_count: 0
              }
            }
          })
        )

        departments.value = departmentsWithCounts
      } catch (error) {
        console.error('Error loading departments:', error)
      } finally {
        loading.value = false
      }
    }

    const editDepartment = (department) => {
      selectedDepartment.value = { ...department }
      showEditModal.value = true
    }

    const deleteDepartment = async (department) => {
      if (confirm(`Are you sure you want to delete the ${department.name} department?`)) {
        try {
          await departmentAPI.delete(department.id)
          await loadDepartments()
        } catch (error) {
          console.error('Error deleting department:', error)
          alert('Error deleting department. Please make sure there are no employees assigned to this department.')
        }
      }
    }

    const viewDepartmentDetails = (department) => {
      selectedDepartment.value = department
      showDetailsModal.value = true
    }

    const closeModal = () => {
      showCreateModal.value = false
      showEditModal.value = false
      selectedDepartment.value = null
    }

    const handleDepartmentSaved = () => {
      closeModal()
      loadDepartments()
    }

    onMounted(() => {
      loadDepartments()
    })

    return {
      loading,
      departments,
      totalStats,
      averageEmployeesPerDept,
      showCreateModal,
      showEditModal,
      showDetailsModal,
      selectedDepartment,
      getInitials,
      editDepartment,
      deleteDepartment,
      viewDepartmentDetails,
      closeModal,
      handleDepartmentSaved
    }
  }
}
</script>

<style scoped>
.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>