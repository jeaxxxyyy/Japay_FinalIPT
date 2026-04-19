<template>
  <div class="dashboard-container">
    <h1 class="text-3xl font-bold mb-8">Reporting Dashboard</h1>

    <!-- Key Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
      <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-gray-600 text-sm">Total Revenue</p>
            <p class="text-2xl font-bold">${{ formatCurrency(totalRevenue) }}</p>
          </div>
          <div class="text-3xl">💰</div>
        </div>
      </div>

      <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-gray-600 text-sm">Active Users</p>
            <p class="text-2xl font-bold">{{ activeUsers }}</p>
          </div>
          <div class="text-3xl">👥</div>
        </div>
      </div>

      <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-gray-600 text-sm">SOAs Sent</p>
            <p class="text-2xl font-bold">{{ soasByStatus.sent?.total || 0 }}</p>
          </div>
          <div class="text-3xl">📨</div>
        </div>
      </div>

      <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-gray-600 text-sm">SOAs Paid</p>
            <p class="text-2xl font-bold">{{ soasByStatus.paid?.total || 0 }}</p>
          </div>
          <div class="text-3xl">✅</div>
        </div>
      </div>
    </div>

    <!-- SOAs by Status -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
      <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4">SOAs by Status</h2>
        <div class="space-y-3">
          <div v-for="(count, status) in soasByStatus" :key="status" class="flex items-center justify-between">
            <span class="capitalize">{{ status }}</span>
            <div class="flex items-center gap-2">
              <div class="w-32 bg-gray-200 rounded-full h-2">
                <div class="bg-blue-500 h-2 rounded-full" :style="{ width: calculatePercentage(count.total) + '%' }"></div>
              </div>
              <span class="font-bold text-lg">{{ count.total }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Orders by Month -->
      <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4">Orders by Month</h2>
        <div class="space-y-2">
          <div v-for="month in ordersByMonth" :key="month.month" class="flex items-center justify-between">
            <span>{{ formatMonth(month.month) }}</span>
            <span class="font-bold">{{ month.total }} orders</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Audit Logs -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
      <h2 class="text-xl font-bold mb-4">Recent Activity</h2>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-100">
            <tr>
              <th class="text-left p-3">Model</th>
              <th class="text-left p-3">Action</th>
              <th class="text-left p-3">User</th>
              <th class="text-left p-3">Date</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="log in recentAuditLogs" :key="log.id" class="border-t hover:bg-gray-50">
              <td class="p-3">{{ log.model }}</td>
              <td class="p-3">
                <span :class="getActionBadgeClass(log.action)">
                  {{ log.action }}
                </span>
              </td>
              <td class="p-3">{{ log.user?.name || 'System' }}</td>
              <td class="p-3 text-gray-600">{{ formatDate(log.created_at) }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Report Links -->
    <div class="bg-white rounded-lg shadow p-6">
      <h2 class="text-xl font-bold mb-4">Detailed Reports</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <Link href="/reporting/soa" class="block p-4 border border-gray-300 rounded-lg hover:shadow-lg transition">
          <div class="text-2xl mb-2">📋</div>
          <h3 class="font-bold">SOA Report</h3>
          <p class="text-sm text-gray-600">Detailed Statement of Account analytics</p>
        </Link>

        <Link href="/reporting/orders" class="block p-4 border border-gray-300 rounded-lg hover:shadow-lg transition">
          <div class="text-2xl mb-2">📦</div>
          <h3 class="font-bold">Orders Report</h3>
          <p class="text-sm text-gray-600">Order history and trends</p>
        </Link>

        <Link href="/reporting/audit" class="block p-4 border border-gray-300 rounded-lg hover:shadow-lg transition">
          <div class="text-2xl mb-2">🔍</div>
          <h3 class="font-bold">Audit Log</h3>
          <p class="text-sm text-gray-600">System activity and changes</p>
        </Link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
  soasByStatus: Object,
  ordersByMonth: Array,
  totalRevenue: Number,
  activeUsers: Number,
  recentAuditLogs: Array,
});

const totalSoaCount = computed(() =>
  Object.values(props.soasByStatus || {}).reduce((sum, item) => sum + item.total, 0)
);

const formatCurrency = (value) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD',
  }).format(value).slice(1);
};

const formatMonth = (monthStr) => {
  const [year, month] = monthStr.split('-');
  return new Date(year, month - 1).toLocaleString('default', { month: 'short', year: 'numeric' });
};

const formatDate = (date) => {
  return new Date(date).toLocaleString();
};

const calculatePercentage = (count) => {
  const total = totalSoaCount.value || 1;
  return (count / total) * 100;
};

const getActionBadgeClass = (action) => {
  const classes = {
    created: 'bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-semibold',
    updated: 'bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-semibold',
    deleted: 'bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-semibold',
  };
  return classes[action] || classes.updated;
};
</script>

<style scoped>
.dashboard-container {
  padding: 2rem;
}
</style>
