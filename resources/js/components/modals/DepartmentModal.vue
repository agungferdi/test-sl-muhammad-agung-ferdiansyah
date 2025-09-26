<template>
  <div
    v-if="show"
    class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50"
    @click="close"
  >
    <div
      class="relative top-20 mx-auto p-5 border w-11/12 md:w-2/3 lg:w-1/2 shadow-lg rounded-md bg-white"
      @click.stop
    >
      <!-- Modal Header -->
      <div class="flex items-center justify-between pb-4 border-b">
        <h3 class="text-lg font-medium text-gray-900">
          {{ department ? 'Edit Department' : 'Add New Department' }}
        </h3>
        <button
          @click="close"
          class="text-gray-400 hover:text-gray-600"
        >
          <XMarkIcon class="h-6 w-6" />
        </button>
      </div>

      <!-- Modal Body -->
      <form @submit.prevent="saveDepartment" class="mt-6">
        <div class="space-y-6">
          <!-- Department Name -->
          <div>
            <label for="name" class="block text-sm font-medium text-gray-700">
              Department Name *
            </label>
            <input
              id="name"
              v-model="form.name"
              type="text"
              required
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              :class="{ 'border-red-300': errors.name }"
              placeholder="e.g., Human Resources"
            />
            <p v-if="errors.name" class="mt-1 text-sm text-red-600">
              {{ errors.name[0] }}
            </p>
          </div>

          <!-- Department Code -->
          <div>
            <label for="code" class="block text-sm font-medium text-gray-700">
              Department Code *
            </label>
            <input
              id="code"
              v-model="form.code"
              type="text"
              required
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              :class="{ 'border-red-300': errors.code }"
              placeholder="e.g., HR"
              maxlength="10"
            />
            <p v-if="errors.code" class="mt-1 text-sm text-red-600">
              {{ errors.code[0] }}
            </p>
            <p class="mt-1 text-sm text-gray-500">
              Short code for the department (max 10 characters)
            </p>
          </div>

          <!-- Description -->
          <div>
            <label for="description" class="block text-sm font-medium text-gray-700">
              Description
            </label>
            <textarea
              id="description"
              v-model="form.description"
              rows="4"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              :class="{ 'border-red-300': errors.description }"
              placeholder="Brief description of the department's role and responsibilities"
            ></textarea>
            <p v-if="errors.description" class="mt-1 text-sm text-red-600">
              {{ errors.description[0] }}
            </p>
          </div>

          <!-- Budget -->
          <div>
            <label for="budget" class="block text-sm font-medium text-gray-700">
              Annual Budget
            </label>
            <div class="mt-1 relative rounded-md shadow-sm">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <span class="text-gray-500 sm:text-sm">$</span>
              </div>
              <input
                id="budget"
                v-model="form.budget"
                type="number"
                step="0.01"
                class="pl-7 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                :class="{ 'border-red-300': errors.budget }"
                placeholder="0.00"
              />
            </div>
            <p v-if="errors.budget" class="mt-1 text-sm text-red-600">
              {{ errors.budget[0] }}
            </p>
          </div>

          <!-- Location -->
          <div>
            <label for="location" class="block text-sm font-medium text-gray-700">
              Location
            </label>
            <input
              id="location"
              v-model="form.location"
              type="text"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              :class="{ 'border-red-300': errors.location }"
              placeholder="e.g., Building A, Floor 3"
            />
            <p v-if="errors.location" class="mt-1 text-sm text-red-600">
              {{ errors.location[0] }}
            </p>
          </div>

          <!-- Status -->
          <div>
            <label for="status" class="block text-sm font-medium text-gray-700">
              Status
            </label>
            <select
              id="status"
              v-model="form.status"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
              :class="{ 'border-red-300': errors.status }"
            >
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
            <p v-if="errors.status" class="mt-1 text-sm text-red-600">
              {{ errors.status[0] }}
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
            <span v-else>{{ department ? 'Update Department' : 'Create Department' }}</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import { ref, watch } from 'vue'
import { XMarkIcon } from '@heroicons/vue/24/solid'
import { departmentAPI } from '@/services/api'
import { handleApiError } from '@/utils/helpers'

export default {
  name: 'DepartmentModal',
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
  emits: ['close', 'saved'],
  setup(props, { emit }) {
    const saving = ref(false)
    const errors = ref({})

    const form = ref({
      name: '',
      code: '',
      description: '',
      budget: '',
      location: '',
      status: 'active'
    })

    const resetForm = () => {
      form.value = {
        name: '',
        code: '',
        description: '',
        budget: '',
        location: '',
        status: 'active'
      }
      errors.value = {}
    }

    const populateForm = (department) => {
      if (department) {
        form.value = {
          name: department.name || '',
          code: department.code || '',
          description: department.description || '',
          budget: department.budget || '',
          location: department.location || '',
          status: department.status || 'active'
        }
      } else {
        resetForm()
      }
    }

    const close = () => {
      resetForm()
      emit('close')
    }

    const saveDepartment = async () => {
      try {
        saving.value = true
        errors.value = {}

        const departmentData = { ...form.value }
        
        // Convert empty strings to null for optional fields
        Object.keys(departmentData).forEach(key => {
          if (departmentData[key] === '') {
            departmentData[key] = null
          }
        })

        if (props.department) {
          // Update existing department
          await departmentAPI.update(props.department.id, departmentData)
        } else {
          // Create new department
          await departmentAPI.create(departmentData)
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

    // Watch for department prop changes
    watch(() => props.department, (newDepartment) => {
      populateForm(newDepartment)
    }, { immediate: true })

    // Watch for show prop changes
    watch(() => props.show, (show) => {
      if (show) {
        populateForm(props.department)
      }
    })

    return {
      saving,
      errors,
      form,
      close,
      saveDepartment
    }
  }
}
</script>