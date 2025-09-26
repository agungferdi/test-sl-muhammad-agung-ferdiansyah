<template>
  <div
    v-if="show && department"
    class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50"
    @click="close"
  >
    <div
      class="relative top-10 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-2/3 shadow-lg rounded-md bg-white"
      @click.stop
    >
      <!-- Modal Header -->
      <div class="flex items-center justify-between pb-4 border-b">
        <div>
          <h3 class="text-xl font-semibold text-gray-900">{{ department.name }}</h3>
          <p class="text-sm text-gray-600">{{ department.code }}</p>
        </div>
        <button
          @click="close"
          class="text-gray-400 hover:text-gray-600"
        >
          <XMarkIcon class="h-6 w-6" />
        </button>
      </div>

      <!-- Modal Body -->
      <div class="mt-6">
        <!-- Department Information -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <!-- Main Information -->
          <div class="lg:col-span-2 space-y-6">
            <!-- Description -->
            <div>
              <h4 class="text-md font-medium text-gray-900 mb-3">Description</h4>
              <p class="text-gray-700">
                {{ department.description || 'No description available for this department.' }}
              </p>
            </div>

            <!-- Department Statistics -->
            <div>
              <h4 class="text-md font-medium text-gray-900 mb-3">Department Statistics</h4>
              <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-blue-50 p-4 rounded-lg text-center">
                  <div class="text-2xl font-bold text-blue-600">{{ department.employees_count || 0 }}</div>
                  <div class="text-sm text-gray-600">Total Employees</div>
                </div>
                <div class="bg-green-50 p-4 rounded-lg text-center">
                  <div class="text-2xl font-bold text-green-600">{{ department.positions_count || 0 }}</div>
                  <div class="text-sm text-gray-600">Positions</div>
                </div>
                <div class="bg-purple-50 p-4 rounded-lg text-center">
                  <div class="text-2xl font-bold text-purple-600">{{ attendanceRate }}%</div>
                  <div class="text-sm text-gray-600">Attendance Rate</div>
                </div>
                <div class="bg-orange-50 p-4 rounded-lg text-center">
                  <div class="text-2xl font-bold text-orange-600">{{ averageSalary }}</div>
                  <div class="text-sm text-gray-600">Avg Salary</div>
                </div>
              </div>
            </div>

            <!-- Recent Employees -->
            <div v-if="recentEmployees.length > 0">
              <h4 class="text-md font-medium text-gray-900 mb-3">Recent Employees</h4>
              <div class="space-y-3">
                <div
                  v-for="employee in recentEmployees"
                  :key="employee.id"
                  class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"
                >
                  <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                      <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                        <span class="text-white text-sm font-medium">
                          {{ getInitials(employee.first_name, employee.last_name) }}
                        </span>
                      </div>
                    </div>
                    <div class="ml-3">
                      <p class="text-sm font-medium text-gray-900">
                        {{ employee.first_name }} {{ employee.last_name }}
                      </p>
                      <p class="text-xs text-gray-500">
                        {{ employee.position?.title }}
                      </p>
                    </div>
                  </div>
                  <div class="text-xs text-gray-500">
                    {{ formatDate(employee.hire_date) }}
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Sidebar Information -->
          <div class="space-y-6">
            <!-- Department Details -->
            <div class="bg-gray-50 p-4 rounded-lg">
              <h4 class="text-md font-medium text-gray-900 mb-3">Department Details</h4>
              <dl class="space-y-3">
                <div>
                  <dt class="text-xs font-medium text-gray-500 uppercase">Status</dt>
                  <dd class="mt-1">
                    <span
                      class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                      :class="getStatusColor(department.status)"
                    >
                      {{ capitalize(department.status) }}
                    </span>
                  </dd>
                </div>
                <div v-if="department.budget">
                  <dt class="text-xs font-medium text-gray-500 uppercase">Annual Budget</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ formatCurrency(department.budget) }}</dd>
                </div>
                <div v-if="department.location">
                  <dt class="text-xs font-medium text-gray-500 uppercase">Location</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ department.location }}</dd>
                </div>
                <div v-if="department.created_at">
                  <dt class="text-xs font-medium text-gray-500 uppercase">Created</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ formatDate(department.created_at) }}</dd>
                </div>
              </dl>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white border border-gray-200 p-4 rounded-lg">
              <h4 class="text-md font-medium text-gray-900 mb-3">Quick Actions</h4>
              <div class="space-y-2">
                <router-link
                  :to="`/employees?department=${department.id}`"
                  class="block w-full text-left px-3 py-2 text-sm font-medium text-blue-600 bg-blue-50 rounded-md hover:bg-blue-100"
                >
                  View All Employees
                </router-link>
                <router-link
                  :to="`/attendance?department=${department.id}`"
                  class="block w-full text-left px-3 py-2 text-sm font-medium text-gray-700 bg-gray-50 rounded-md hover:bg-gray-100"
                >
                  View Attendance
                </router-link>
                <router-link
                  :to="`/payroll?department=${department.id}`"
                  class="block w-full text-left px-3 py-2 text-sm font-medium text-gray-700 bg-gray-50 rounded-md hover:bg-gray-100"
                >
                  View Payroll
                </router-link>
              </div>
            </div>

            <!-- Department Manager -->
            <div v-if="department.manager" class="bg-white border border-gray-200 p-4 rounded-lg">
              <h4 class="text-md font-medium text-gray-900 mb-3">Department Manager</h4>
              <div class="flex items-center">
                <div class="flex-shrink-0 h-12 w-12">
                  <div class="h-12 w-12 rounded-full bg-blue-500 flex items-center justify-center">
                    <span class="text-white font-medium">
                      {{ getInitials(department.manager.first_name, department.manager.last_name) }}
                    </span>
                  </div>
                </div>
                <div class="ml-3">
                  <p class="text-sm font-medium text-gray-900">
                    {{ department.manager.first_name }} {{ department.manager.last_name }}
                  </p>
                  <p class="text-xs text-gray-500">{{ department.manager.position?.title }}</p>
                  <p class="text-xs text-gray-500">{{ department.manager.email }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="flex items-center justify-end pt-6 border-t mt-6">
        <button
          @click="close"
          class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
        >
          Close
        </button>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted, watch } from 'vue'
import { XMarkIcon } from '@heroicons/vue/24/solid'
import { employeeAPI } from '@/services/api'
import { formatDate, formatCurrency, capitalize, getStatusColor } from '@/utils/helpers'

export default {
  name: 'DepartmentDetailsModal',
  components: {
    XMarkIcon
  },
  props: {
    show: {
      type: Boolean,
      default: false
    },
    department: {
      type: Object,
      default: null
    }
  },
  emits: ['close'],
  setup(props, { emit }) {
    const recentEmployees = ref([])
    const attendanceRate = ref(85)
    const averageSalary = ref('$0')

    const getInitials = (firstName, lastName) => {
      return `${firstName?.charAt(0) || ''}${lastName?.charAt(0) || ''}`.toUpperCase()
    }

    const loadDepartmentEmployees = async () => {
      if (!props.department?.id) return

      try {
        const response = await employeeAPI.getByDepartment(props.department.id)
        const employees = response.data.data || response.data || []
        
        // Get recent employees (last 5 by hire date)
        recentEmployees.value = employees
          .sort((a, b) => new Date(b.hire_date) - new Date(a.hire_date))
          .slice(0, 5)

        // Calculate average salary
        if (employees.length > 0) {
          const totalSalary = employees.reduce((sum, emp) => sum + (parseFloat(emp.salary) || 0), 0)
          const avgSal = Math.round(totalSalary / employees.length)
          averageSalary.value = avgSal > 0 ? `$${avgSal.toLocaleString()}` : '$0'
        }

        // Mock attendance rate (would come from actual attendance data)
        attendanceRate.value = Math.floor(Math.random() * 15) + 80 // 80-95%
      } catch (error) {
        console.error('Error loading department employees:', error)
      }
    }

    const close = () => {
      emit('close')
    }

    // Watch for department changes
    watch(() => props.department, (newDepartment) => {
      if (newDepartment && props.show) {
        loadDepartmentEmployees()
      }
    })

    // Watch for show changes
    watch(() => props.show, (show) => {
      if (show && props.department) {
        loadDepartmentEmployees()
      }
    })

    return {
      recentEmployees,
      attendanceRate,
      averageSalary,
      getInitials,
      close,
      formatDate,
      formatCurrency,
      capitalize,
      getStatusColor
    }
  }
}
</script>