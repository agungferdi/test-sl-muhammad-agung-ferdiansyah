<template>
  <div
    v-if="show"
    class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50"
    @click="close"
  >
    <div
      class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 shadow-lg rounded-md bg-white"
      @click.stop
    >
      <div class="flex items-center justify-between pb-4 border-b">
        <h3 class="text-lg font-medium text-gray-900">Quick Clock In/Out</h3>
        <button @click="close" class="text-gray-400 hover:text-gray-600">
          <XMarkIcon class="h-6 w-6" />
        </button>
      </div>

      <div class="mt-6">
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700">Select Employee</label>
          <select
            v-model="selectedEmployeeId"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
          >
            <option value="">Choose employee...</option>
            <option v-for="employee in employees" :key="employee.id" :value="employee.id">
              {{ employee.first_name }} {{ employee.last_name }}
            </option>
          </select>
        </div>

        <div class="flex space-x-3">
          <button
            @click="clockIn"
            :disabled="!selectedEmployeeId || processing"
            class="flex-1 bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 disabled:opacity-50"
          >
            Clock In
          </button>
          <button
            @click="clockOut"
            :disabled="!selectedEmployeeId || processing"
            class="flex-1 bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 disabled:opacity-50"
          >
            Clock Out
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref } from 'vue'
import { XMarkIcon } from '@heroicons/vue/24/solid'
import { attendanceAPI } from '@/services/api'

export default {
  name: 'QuickClockModal',
  components: { XMarkIcon },
  props: {
    show: Boolean,
    employees: Array
  },
  emits: ['close', 'clocked'],
  setup(props, { emit }) {
    const selectedEmployeeId = ref('')
    const processing = ref(false)

    const close = () => {
      selectedEmployeeId.value = ''
      emit('close')
    }

    const clockIn = async () => {
      try {
        processing.value = true
        await attendanceAPI.clockIn(selectedEmployeeId.value)
        emit('clocked')
      } catch (error) {
        alert('Error clocking in')
      } finally {
        processing.value = false
      }
    }

    const clockOut = async () => {
      try {
        processing.value = true
        await attendanceAPI.clockOut(selectedEmployeeId.value)
        emit('clocked')
      } catch (error) {
        alert('Error clocking out')
      } finally {
        processing.value = false
      }
    }

    return {
      selectedEmployeeId,
      processing,
      close,
      clockIn,
      clockOut
    }
  }
}
</script>