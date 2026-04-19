<template>
  <div class="report-container">
    <div class="flex justify-between items-center mb-8">
      <h1 class="text-3xl font-bold">Statement of Account Report</h1>
      <div class="space-x-2">
        <button @click="exportReport('pdf')" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
          📥 Export PDF
        </button>
        <button @click="exportReport('csv')" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
          📊 Export CSV
        </button>
      </div>
    </div>

    <!-- Key Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
      <div class="bg-white rounded-lg shadow p-6">
        <p class="text-gray-600 text-sm">Average Days to Payment</p>
        <p class="text-3xl font-bold">{{ avgTimeToPayment }} days</p>
      </div>
      <div class="bg-white rounded-lg shadow p-6">
        <p class="text-gray-600 text-sm">Total SOAs</p>
        <p class="text-3xl font-bold">{{ totalSOAs }}</p>
      </div>
    </div>

    <!-- SOAs by User -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
      <h2 class="text-xl font-bold mb-4">SOAs by User</h2>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-100">
            <tr>
              <th class="text-left p-3">User</th>
              <th class="text-center p-3">Total SOAs</th>
              <th class="text-center p-3">Sent</th>
              <th class="text-center p-3">Approved</th>
              <th class="text-center p-3">Paid</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in soasByUser" :key="item.user_id" class="border-t hover:bg-gray-50">
              <td class="p-3">
                <div class="font-semibold">{{ item.user.name }}</div>
                <div class="text-gray-600 text-xs">{{ item.user.email }}</div>
              </td>
              <td class="text-center p-3 font-bold">{{ item.total }}</td>
              <td class="text-center p-3">
                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded text-xs font-semibold">{{ item.sent }}</span>
              </td>
              <td class="text-center p-3">
                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded text-xs font-semibold">{{ item.approved }}</span>
              </td>
              <td class="text-center p-3">
                <span class="bg-green-100 text-green-800 px-3 py-1 rounded text-xs font-semibold">{{ item.paid }}</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Status Trends -->
    <div class="bg-white rounded-lg shadow p-6">
      <h2 class="text-xl font-bold mb-4">Status Trends (Last 12 Months)</h2>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-100">
            <tr>
              <th class="text-left p-3">Month</th>
              <th class="text-center p-3">Status</th>
              <th class="text-center p-3">Count</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(trend, index) in statusTrends" :key="index" class="border-t hover:bg-gray-50">
              <td class="p-3">{{ formatMonth(trend.month) }}</td>
              <td class="text-center p-3">
                <span :class="getStatusBadgeClass(trend.status)">
                  {{ trend.status }}
                </span>
              </td>
              <td class="text-center p-3 font-bold">{{ trend.total }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  soasByUser: Array,
  statusTrends: Array,
  avgTimeToPayment: Number,
});

const totalSOAs = computed(() => {
  return props.soasByUser.reduce((sum, item) => sum + item.total, 0);
});

const formatMonth = (monthStr) => {
  const [year, month] = monthStr.split('-');
  return new Date(year, month - 1).toLocaleString('default', { month: 'short', year: 'numeric' });
};

const getStatusBadgeClass = (status) => {
  const classes = {
    draft: 'bg-gray-100 text-gray-800',
    sent: 'bg-blue-100 text-blue-800',
    approved: 'bg-yellow-100 text-yellow-800',
    rejected: 'bg-red-100 text-red-800',
    paid: 'bg-green-100 text-green-800',
  };
  return (classes[status] || classes.draft) + ' px-3 py-1 rounded text-xs font-semibold';
};

const exportReport = (format) => {
  window.location.href = `/reporting/export/soa/${format}`;
};
</script>

<style scoped>
.report-container {
  padding: 2rem;
}
</style>
