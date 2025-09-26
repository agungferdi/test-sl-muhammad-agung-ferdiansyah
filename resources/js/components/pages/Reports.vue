<template>
  <div class="px-4 py-6 sm:px-0">
    <!-- Page Header -->
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">Reports & Analytics</h1>
      <p class="mt-2 text-gray-600">Generate comprehensive reports and analyze employee data</p>
    </div>

    <!-- Report Categories -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
      <!-- Employee Reports -->
      <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center mb-4">
          <UsersIcon class="h-8 w-8 text-blue-600" />
          <h3 class="ml-3 text-lg font-medium text-gray-900">Employee Reports</h3>
        </div>
        <p class="text-sm text-gray-600 mb-4">
          Generate detailed reports on employee information, demographics, and performance.
        </p>
        <div class="space-y-2">
          <button
            @click="generateReport('employee-list')"
            class="w-full text-left px-3 py-2 text-sm text-blue-600 hover:bg-blue-50 rounded-md"
          >
            Employee Directory
          </button>
          <button
            @click="generateReport('employee-performance')"
            class="w-full text-left px-3 py-2 text-sm text-blue-600 hover:bg-blue-50 rounded-md"
          >
            Performance Summary
          </button>
          <button
            @click="generateReport('new-hires')"
            class="w-full text-left px-3 py-2 text-sm text-blue-600 hover:bg-blue-50 rounded-md"
          >
            New Hires Report
          </button>
        </div>
      </div>

      <!-- Attendance Reports -->
      <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center mb-4">
          <ClockIcon class="h-8 w-8 text-green-600" />
          <h3 class="ml-3 text-lg font-medium text-gray-900">Attendance Reports</h3>
        </div>
        <p class="text-sm text-gray-600 mb-4">
          Track attendance patterns, absences, and punctuality across your organization.
        </p>
        <div class="space-y-2">
          <button
            @click="generateReport('daily-attendance')"
            class="w-full text-left px-3 py-2 text-sm text-green-600 hover:bg-green-50 rounded-md"
          >
            Daily Attendance
          </button>
          <button
            @click="generateReport('monthly-attendance')"
            class="w-full text-left px-3 py-2 text-sm text-green-600 hover:bg-green-50 rounded-md"
          >
            Monthly Summary
          </button>
          <button
            @click="generateReport('absence-report')"
            class="w-full text-left px-3 py-2 text-sm text-green-600 hover:bg-green-50 rounded-md"
          >
            Absence Analysis
          </button>
        </div>
      </div>

      <!-- Payroll Reports -->
      <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center mb-4">
          <CurrencyDollarIcon class="h-8 w-8 text-purple-600" />
          <h3 class="ml-3 text-lg font-medium text-gray-900">Payroll Reports</h3>
        </div>
        <p class="text-sm text-gray-600 mb-4">
          Generate payroll summaries, salary analysis, and compensation reports.
        </p>
        <div class="space-y-2">
          <button
            @click="generateReport('payroll-summary')"
            class="w-full text-left px-3 py-2 text-sm text-purple-600 hover:bg-purple-50 rounded-md"
          >
            Payroll Summary
          </button>
          <button
            @click="generateReport('salary-analysis')"
            class="w-full text-left px-3 py-2 text-sm text-purple-600 hover:bg-purple-50 rounded-md"
          >
            Salary Analysis
          </button>
          <button
            @click="generateReport('overtime-report')"
            class="w-full text-left px-3 py-2 text-sm text-purple-600 hover:bg-purple-50 rounded-md"
          >
            Overtime Report
          </button>
        </div>
      </div>

      <!-- Department Reports -->
      <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center mb-4">
          <BuildingOfficeIcon class="h-8 w-8 text-orange-600" />
          <h3 class="ml-3 text-lg font-medium text-gray-900">Department Reports</h3>
        </div>
        <p class="text-sm text-gray-600 mb-4">
          Analyze department performance, headcount, and budget utilization.
        </p>
        <div class="space-y-2">
          <button
            @click="generateReport('department-overview')"
            class="w-full text-left px-3 py-2 text-sm text-orange-600 hover:bg-orange-50 rounded-md"
          >
            Department Overview
          </button>
          <button
            @click="generateReport('headcount-analysis')"
            class="w-full text-left px-3 py-2 text-sm text-orange-600 hover:bg-orange-50 rounded-md"
          >
            Headcount Analysis
          </button>
          <button
            @click="generateReport('budget-utilization')"
            class="w-full text-left px-3 py-2 text-sm text-orange-600 hover:bg-orange-50 rounded-md"
          >
            Budget Utilization
          </button>
        </div>
      </div>

      <!-- Custom Reports -->
      <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center mb-4">
          <DocumentTextIcon class="h-8 w-8 text-red-600" />
          <h3 class="ml-3 text-lg font-medium text-gray-900">Custom Reports</h3>
        </div>
        <p class="text-sm text-gray-600 mb-4">
          Create custom reports with specific filters and data points.
        </p>
        <div class="space-y-2">
          <button
            @click="showCustomReportModal = true"
            class="w-full text-left px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded-md"
          >
            Custom Report Builder
          </button>
          <button
            @click="generateReport('saved-reports')"
            class="w-full text-left px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded-md"
          >
            Saved Reports
          </button>
          <button
            @click="generateReport('scheduled-reports')"
            class="w-full text-left px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded-md"
          >
            Scheduled Reports
          </button>
        </div>
      </div>

      <!-- Analytics Dashboard -->
      <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center mb-4">
          <ChartBarIcon class="h-8 w-8 text-indigo-600" />
          <h3 class="ml-3 text-lg font-medium text-gray-900">Analytics</h3>
        </div>
        <p class="text-sm text-gray-600 mb-4">
          View interactive charts and analytics for data-driven insights.
        </p>
        <div class="space-y-2">
          <button
            @click="viewAnalytics('trends')"
            class="w-full text-left px-3 py-2 text-sm text-indigo-600 hover:bg-indigo-50 rounded-md"
          >
            Trend Analysis
          </button>
          <button
            @click="viewAnalytics('kpis')"
            class="w-full text-left px-3 py-2 text-sm text-indigo-600 hover:bg-indigo-50 rounded-md"
          >
            Key Performance Indicators
          </button>
          <button
            @click="viewAnalytics('forecasting')"
            class="w-full text-left px-3 py-2 text-sm text-indigo-600 hover:bg-indigo-50 rounded-md"
          >
            Predictive Analytics
          </button>
        </div>
      </div>
    </div>

    <!-- Recent Reports -->
    <div class="bg-white shadow rounded-lg">
      <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-medium text-gray-900">Recent Reports</h3>
      </div>
      <div class="p-6">
        <div v-if="recentReports.length > 0" class="space-y-4">
          <div
            v-for="report in recentReports"
            :key="report.id"
            class="flex items-center justify-between p-4 bg-gray-50 rounded-lg"
          >
            <div class="flex items-center">
              <component :is="report.icon" class="h-6 w-6 text-gray-400 mr-3" />
              <div>
                <p class="text-sm font-medium text-gray-900">{{ report.name }}</p>
                <p class="text-xs text-gray-500">Generated {{ formatDateTime(report.created_at) }}</p>
              </div>
            </div>
            <div class="flex items-center space-x-3">
              <span
                class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                :class="report.status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'"
              >
                {{ capitalize(report.status) }}
              </span>
              <button
                v-if="report.status === 'completed'"
                @click="downloadReport(report)"
                class="text-blue-600 hover:text-blue-900 text-sm font-medium"
              >
                Download
              </button>
            </div>
          </div>
        </div>
        <div v-else class="text-center py-8">
          <DocumentTextIcon class="mx-auto h-12 w-12 text-gray-400" />
          <h3 class="mt-2 text-sm font-medium text-gray-900">No recent reports</h3>
          <p class="mt-1 text-sm text-gray-500">Generate your first report using the options above.</p>
        </div>
      </div>
    </div>

    <!-- Custom Report Modal Placeholder -->
    <div v-if="showCustomReportModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white p-6 rounded-lg max-w-lg w-full mx-4">
        <h3 class="text-lg font-medium mb-4">Custom Report Builder</h3>
        <p class="text-gray-600 mb-4">Custom report builder functionality will be implemented here.</p>
        <div class="flex justify-end space-x-3">
          <button
            @click="showCustomReportModal = false"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50"
          >
            Cancel
          </button>
          <button
            @click="showCustomReportModal = false"
            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700"
          >
            Generate Report
          </button>
        </div>
      </div>
    </div>

    <!-- Loading/Processing Modal -->
    <div v-if="processingReport" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white p-6 rounded-lg">
        <div class="flex items-center">
          <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
          <span class="ml-3 text-gray-700">Generating report...</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref } from 'vue'
import {
  UsersIcon,
  ClockIcon,
  CurrencyDollarIcon,
  BuildingOfficeIcon,
  DocumentTextIcon,
  ChartBarIcon
} from '@heroicons/vue/24/outline'
import { formatDateTime, capitalize } from '@/utils/helpers'

export default {
  name: 'Reports',
  components: {
    UsersIcon,
    ClockIcon,
    CurrencyDollarIcon,
    BuildingOfficeIcon,
    DocumentTextIcon,
    ChartBarIcon
  },
  setup() {
    const showCustomReportModal = ref(false)
    const processingReport = ref(false)

    // Mock recent reports data
    const recentReports = ref([
      {
        id: 1,
        name: 'Monthly Attendance Report',
        status: 'completed',
        created_at: new Date(Date.now() - 86400000).toISOString(),
        icon: ClockIcon
      },
      {
        id: 2,
        name: 'Employee Directory',
        status: 'completed',
        created_at: new Date(Date.now() - 172800000).toISOString(),
        icon: UsersIcon
      },
      {
        id: 3,
        name: 'Payroll Summary',
        status: 'processing',
        created_at: new Date(Date.now() - 3600000).toISOString(),
        icon: CurrencyDollarIcon
      }
    ])

    const generateReport = async (reportType) => {
      processingReport.value = true
      
      // Simulate report generation
      setTimeout(() => {
        processingReport.value = false
        alert(`${reportType} report generated successfully! In a real application, this would either download the report or show the results.`)
      }, 2000)
    }

    const viewAnalytics = (analyticsType) => {
      alert(`${analyticsType} analytics will be implemented here. This would show interactive charts and data visualizations.`)
    }

    const downloadReport = (report) => {
      alert(`Downloading ${report.name}... In a real application, this would trigger a file download.`)
    }

    return {
      showCustomReportModal,
      processingReport,
      recentReports,
      generateReport,
      viewAnalytics,
      downloadReport,
      formatDateTime,
      capitalize
    }
  }
}
</script>