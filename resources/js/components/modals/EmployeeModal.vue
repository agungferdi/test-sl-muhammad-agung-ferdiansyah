<template>
  <div
    v-if="show"
    class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50"
    @click="close"
  >
    <div
      class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white"
      @click.stop
    >
      <!-- Modal Header -->
      <div class="flex items-center justify-between pb-4 border-b">
        <h3 class="text-lg font-medium text-gray-900">
          {{ employee ? 'Edit Employee' : 'Add New Employee' }}
        </h3>
        <button
          @click="close"
          class="text-gray-400 hover:text-gray-600"
        >
          <XMarkIcon class="h-6 w-6" />
        </button>
      </div>

      <!-- Modal Body -->
      <form @submit.prevent="saveEmployee" class="mt-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Personal Information -->
          <div class="md:col-span-2">
            <h4 class="text-md font-medium text-gray-900 mb-4">Personal Information</h4>
          </div>

          <!-- First Name -->
          <div>
            <label for="first_name" class="block text-sm font-medium text-gray-700">
              First Name *
            </label>
            <input
              id="first_name"
              v-model="form.first_name"
              type="text"
              required
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              :class="{ 'border-red-300': errors.first_name }"
            />
            <p v-if="errors.first_name" class="mt-1 text-sm text-red-600">
              {{ errors.first_name[0] }}
            </p>
          </div>

          <!-- Last Name -->
          <div>
            <label for="last_name" class="block text-sm font-medium text-gray-700">
              Last Name *
            </label>
            <input
              id="last_name"
              v-model="form.last_name"
              type="text"
              required
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              :class="{ 'border-red-300': errors.last_name }"
            />
            <p v-if="errors.last_name" class="mt-1 text-sm text-red-600">
              {{ errors.last_name[0] }}
            </p>
          </div>

          <!-- Email -->
          <div>
            <label for="email" class="block text-sm font-medium text-gray-700">
              Email *
            </label>
            <input
              id="email"
              v-model="form.email"
              type="email"
              required
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              :class="{ 'border-red-300': errors.email }"
            />
            <p v-if="errors.email" class="mt-1 text-sm text-red-600">
              {{ errors.email[0] }}
            </p>
          </div>

          <!-- Phone -->
          <div>
            <label for="phone" class="block text-sm font-medium text-gray-700">
              Phone
            </label>
            <input
              id="phone"
              v-model="form.phone"
              type="text"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              :class="{ 'border-red-300': errors.phone }"
            />
            <p v-if="errors.phone" class="mt-1 text-sm text-red-600">
              {{ errors.phone[0] }}
            </p>
          </div>

          <!-- Date of Birth -->
          <div>
            <label for="date_of_birth" class="block text-sm font-medium text-gray-700">
              Date of Birth
            </label>
            <input
              id="date_of_birth"
              v-model="form.date_of_birth"
              type="date"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              :class="{ 'border-red-300': errors.date_of_birth }"
            />
            <p v-if="errors.date_of_birth" class="mt-1 text-sm text-red-600">
              {{ errors.date_of_birth[0] }}
            </p>
          </div>

          <!-- Gender -->
          <div>
            <label for="gender" class="block text-sm font-medium text-gray-700">
              Gender
            </label>
            <select
              id="gender"
              v-model="form.gender"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              :class="{ 'border-red-300': errors.gender }"
            >
              <option value="">Select Gender</option>
              <option value="male">Male</option>
              <option value="female">Female</option>
              <option value="other">Other</option>
            </select>
            <p v-if="errors.gender" class="mt-1 text-sm text-red-600">
              {{ errors.gender[0] }}
            </p>
          </div>

          <!-- Employment Information -->
          <div class="md:col-span-2 mt-6">
            <h4 class="text-md font-medium text-gray-900 mb-4">Employment Information</h4>
          </div>

          <!-- Employee ID -->
          <div>
            <label for="employee_id" class="block text-sm font-medium text-gray-700">
              Employee ID *
            </label>
            <input
              id="employee_id"
              v-model="form.employee_id"
              type="text"
              required
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              :class="{ 'border-red-300': errors.employee_id }"
            />
            <p v-if="errors.employee_id" class="mt-1 text-sm text-red-600">
              {{ errors.employee_id[0] }}
            </p>
          </div>

          <!-- Department -->
          <div>
            <label for="department_id" class="block text-sm font-medium text-gray-700">
              Department *
            </label>
            <select
              id="department_id"
              v-model="form.department_id"
              required
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              :class="{ 'border-red-300': errors.department_id }"
              @change="loadPositionsByDepartment"
            >
              <option value="">Select Department</option>
              <option
                v-for="department in departments"
                :key="department.id"
                :value="department.id"
              >
                {{ department.name }}
              </option>
            </select>
            <p v-if="errors.department_id" class="mt-1 text-sm text-red-600">
              {{ errors.department_id[0] }}
            </p>
          </div>

          <!-- Position -->
          <div>
            <label for="position_id" class="block text-sm font-medium text-gray-700">
              Position *
            </label>
            <select
              id="position_id"
              v-model="form.position_id"
              required
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              :class="{ 'border-red-300': errors.position_id }"
            >
              <option value="">Select Position</option>
              <option
                v-for="position in filteredPositions"
                :key="position.id"
                :value="position.id"
              >
                {{ position.title }}
              </option>
            </select>
            <p v-if="errors.position_id" class="mt-1 text-sm text-red-600">
              {{ errors.position_id[0] }}
            </p>
          </div>

          <!-- Hire Date -->
          <div>
            <label for="hire_date" class="block text-sm font-medium text-gray-700">
              Hire Date *
            </label>
            <input
              id="hire_date"
              v-model="form.hire_date"
              type="date"
              required
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              :class="{ 'border-red-300': errors.hire_date }"
            />
            <p v-if="errors.hire_date" class="mt-1 text-sm text-red-600">
              {{ errors.hire_date[0] }}
            </p>
          </div>

          <!-- Status -->
          <div>
            <label for="status" class="block text-sm font-medium text-gray-700">
              Status *
            </label>
            <select
              id="status"
              v-model="form.status"
              required
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              :class="{ 'border-red-300': errors.status }"
            >
              <option value="">Select Status</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
            <p v-if="errors.status" class="mt-1 text-sm text-red-600">
              {{ errors.status[0] }}
            </p>
          </div>

          <!-- Salary -->
          <div>
            <label for="salary" class="block text-sm font-medium text-gray-700">
              Salary
            </label>
            <input
              id="salary"
              v-model="form.salary"
              type="number"
              step="0.01"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              :class="{ 'border-red-300': errors.salary }"
            />
            <p v-if="errors.salary" class="mt-1 text-sm text-red-600">
              {{ errors.salary[0] }}
            </p>
          </div>

          <!-- Address -->
          <div class="md:col-span-2">
            <label for="address" class="block text-sm font-medium text-gray-700">
              Address
            </label>
            <textarea
              id="address"
              v-model="form.address"
              rows="3"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              :class="{ 'border-red-300': errors.address }"
            ></textarea>
            <p v-if="errors.address" class="mt-1 text-sm text-red-600">
              {{ errors.address[0] }}
            </p>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="flex items-center justify-end pt-6 border-t mt-6 space-x-3">
          <button
            type="button"
            @click="close"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          >
            Cancel
          </button>
          <button
            type="submit"
            :disabled="saving"
            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
          >
            <span v-if="saving">Saving...</span>
            <span v-else>{{ employee ? 'Update Employee' : 'Create Employee' }}</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import { ref, computed, watch } from 'vue'
import { XMarkIcon } from '@heroicons/vue/24/solid'
import { employeeAPI, positionAPI } from '@/services/api'
import { handleApiError } from '@/utils/helpers'

export default {
  name: 'EmployeeModal',
  components: {
    XMarkIcon
  },
  props: {
    show: {
      type: Boolean,
      default: false
    },
    employee: {
      type: Object,
      default: null
    },
    departments: {
      type: Array,
      default: () => []
    },
    positions: {
      type: Array,
      default: () => []
    }
  },
  emits: ['close', 'saved'],
  setup(props, { emit }) {
    const saving = ref(false)
    const errors = ref({})

    const form = ref({
      first_name: '',
      last_name: '',
      email: '',
      phone: '',
      date_of_birth: '',
      gender: '',
      employee_id: '',
      department_id: '',
      position_id: '',
      hire_date: '',
      status: 'active',
      salary: '',
      address: ''
    })

    const filteredPositions = computed(() => {
      if (!form.value.department_id) return props.positions
      return props.positions.filter(position => 
        position.department_id === parseInt(form.value.department_id)
      )
    })

    const loadPositionsByDepartment = () => {
      // Reset position when department changes
      form.value.position_id = ''
    }

    const resetForm = () => {
      form.value = {
        first_name: '',
        last_name: '',
        email: '',
        phone: '',
        date_of_birth: '',
        gender: '',
        employee_id: '',
        department_id: '',
        position_id: '',
        hire_date: '',
        status: 'active',
        salary: '',
        address: ''
      }
      errors.value = {}
    }

    const populateForm = (employee) => {
      if (employee) {
        form.value = {
          first_name: employee.first_name || '',
          last_name: employee.last_name || '',
          email: employee.email || '',
          phone: employee.phone || '',
          date_of_birth: employee.date_of_birth || '',
          gender: employee.gender || '',
          employee_id: employee.employee_id || '',
          department_id: employee.department_id || '',
          position_id: employee.position_id || '',
          hire_date: employee.hire_date || '',
          status: employee.status || 'active',
          salary: employee.salary || '',
          address: employee.address || ''
        }
      } else {
        resetForm()
      }
    }

    const close = () => {
      resetForm()
      emit('close')
    }

    const saveEmployee = async () => {
      try {
        saving.value = true
        errors.value = {}

        const employeeData = { ...form.value }
        
        // Convert empty strings to null for optional fields
        Object.keys(employeeData).forEach(key => {
          if (employeeData[key] === '') {
            employeeData[key] = null
          }
        })

        if (props.employee) {
          // Update existing employee
          await employeeAPI.update(props.employee.id, employeeData)
        } else {
          // Create new employee
          await employeeAPI.create(employeeData)
        }

        emit('saved')
      } catch (error) {
        if (error.response?.status === 422) {
          errors.value = error.response.data.errors || {}
        } else {
          alert(handleApiError(error))
        }
      } finally {
        saving.value = false
      }
    }

    // Watch for employee prop changes
    watch(() => props.employee, (newEmployee) => {
      populateForm(newEmployee)
    }, { immediate: true })

    // Watch for show prop changes
    watch(() => props.show, (show) => {
      if (show) {
        populateForm(props.employee)
      }
    })

    return {
      saving,
      errors,
      form,
      filteredPositions,
      loadPositionsByDepartment,
      close,
      saveEmployee
    }
  }
}
</script>