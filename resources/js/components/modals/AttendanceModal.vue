<template>
  <div
    v-if="show"
    class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50"
    @click="close"
  >
    <div
      class="relative top-10 mx-auto p-5 border w-11/12 md:w-2/3 shadow-lg rounded-md bg-white"
      @click.stop
    >
      <div class="flex items-center justify-between pb-4 border-b">
        <h3 class="text-lg font-medium text-gray-900">
          {{ attendance ? 'Edit Attendance' : 'Add Attendance Record' }}
        </h3>
        <button @click="close" class="text-gray-400 hover:text-gray-600">
          <XMarkIcon class="h-6 w-6" />
        </button>
      </div>

      <form @submit.prevent="saveAttendance" class="mt-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-medium text-gray-700">Employee *</label>
            <select
              v-model="form.employee_id"
              required
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
            >
              <option value="">Select Employee</option>
              <option v-for="employee in employees" :key="employee.id" :value="employee.id">
                {{ employee.first_name }} {{ employee.last_name }}
              </option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Date *</label>
            <input
              v-model="form.date"
              type="date"
              required
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Check In</label>
            <input
              v-model="form.check_in"
              type="time"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Check Out</label>
            <input
              v-model="form.check_out"
              type="time"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Status *</label>
            <select
              v-model="form.status"
              required
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
            >
              <option value="present">Present</option>
              <option value="absent">Absent</option>
              <option value="late">Late</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Hours Worked</label>
            <input
              v-model="form.hours_worked"
              type="number"
              step="0.5"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
            />
          </div>

          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">Notes</label>
            <textarea
              v-model="form.notes"
              rows="3"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
            ></textarea>
          </div>
        </div>

        <div class="flex items-center justify-end pt-6 border-t mt-6 space-x-3">
          <button
            type="button"
            @click="close"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50"
          >
            Cancel
          </button>
          <button
            type="submit"
            :disabled="saving"
            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 disabled:opacity-50"
          >
            {{ saving ? 'Saving...' : (attendance ? 'Update' : 'Create') }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import { ref, watch } from 'vue'
import { XMarkIcon } from '@heroicons/vue/24/solid'
import { attendanceAPI } from '@/services/api'

export default {
  name: 'AttendanceModal',
  components: { XMarkIcon },
  props: {
    show: Boolean,
    attendance: Object,
    employees: Array
  },
  emits: ['close', 'saved'],
  setup(props, { emit }) {
    const saving = ref(false)
    const form = ref({
      employee_id: '',
      date: new Date().toISOString().split('T')[0],
      check_in: '',
      check_out: '',
      status: 'present',
      hours_worked: '',
      notes: ''
    })

    const close = () => emit('close')

    const saveAttendance = async () => {
      try {
        saving.value = true
        const data = { ...form.value }
        
        if (props.attendance) {
          await attendanceAPI.update(props.attendance.id, data)
        } else {
          await attendanceAPI.create(data)
        }
        
        emit('saved')
      } catch (error) {
        alert('Error saving attendance record')
      } finally {
        saving.value = false
      }
    }

    watch(() => props.attendance, (newAttendance) => {
      if (newAttendance) {
        form.value = {
          employee_id: newAttendance.employee_id || '',
          date: newAttendance.date || '',
          check_in: newAttendance.check_in?.substring(0, 5) || '',
          check_out: newAttendance.check_out?.substring(0, 5) || '',
          status: newAttendance.status || 'present',
          hours_worked: newAttendance.hours_worked || '',
          notes: newAttendance.notes || ''
        }
      } else {
        form.value = {
          employee_id: '',
          date: new Date().toISOString().split('T')[0],
          check_in: '',
          check_out: '',
          status: 'present',
          hours_worked: '',
          notes: ''
        }
      }
    }, { immediate: true })

    return {
      saving,
      form,
      close,
      saveAttendance
    }
  }
}
</script>