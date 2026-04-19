<template>
  <div class="report-container">
    <h1 class="text-3xl font-bold mb-8">Audit Log Report</h1>

    <!-- Summary by Model -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
      <h2 class="text-xl font-bold mb-4">Changes by Model & Action</h2>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div v-for="item in auditSummary" :key="`${item.model}-${item.action}`" class="border rounded-lg p-4">
          <div class="text-sm text-gray-600">{{ item.model }}</div>
          <div class="text-lg font-bold">{{ item.action }}</div>
          <div class="text-2xl text-blue-600">{{ item.total }}</div>
        </div>
      </div>
    </div>

    <!-- User Activity -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
      <h2 class="text-xl font-bold mb-4">User Activity</h2>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-100">
            <tr>
              <th class="text-left p-3">User</th>
              <th class="text-center p-3">Total Changes</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in userActivity" :key="item.user_id" class="border-t hover:bg-gray-50">
              <td class="p-3">
                <div class="font-semibold">{{ item.user.name }}</div>
                <div class="text-gray-600 text-xs">{{ item.user.email }}</div>
              </td>
              <td class="text-center p-3">
                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded font-bold">{{ item.total_changes }}</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Recent Audit Logs -->
    <div class="bg-white rounded-lg shadow p-6">
      <h2 class="text-xl font-bold mb-4">Recent Changes</h2>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-100">
            <tr>
              <th class="text-left p-3">Model</th>
              <th class="text-left p-3">Action</th>
              <th class="text-left p-3">User</th>
              <th class="text-left p-3">Changes</th>
              <th class="text-left p-3">Date</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="log in auditLogs.data" :key="log.id" class="border-t hover:bg-gray-50">
              <td class="p-3">
                <span class="px-3 py-1 bg-gray-100 rounded text-xs font-semibold">{{ shortModelName(log.model) }}</span>
              </td>
              <td class="p-3">
                <span :class="getActionBadgeClass(log.action)">{{ log.action }}</span>
              </td>
              <td class="p-3">{{ log.user?.name || 'System' }}</td>
              <td class="p-3 text-xs">
                <details class="cursor-pointer">
                  <summary class="font-semibold">View Changes</summary>
                  <div class="mt-2 bg-gray-100 p-2 rounded">
                    <div v-if="log.old_values" class="mb-2">
                      <strong>Old:</strong> <pre class="text-xs">{{ JSON.stringify(log.old_values, null, 2) }}</pre>
                    </div>
                    <div v-if="log.new_values" class="mb-2">
                      <strong>New:</strong> <pre class="text-xs">{{ JSON.stringify(log.new_values, null, 2) }}</pre>
                    </div>
                  </div>
                </details>
              </td>
              <td class="p-3 text-gray-600">{{ formatDate(log.created_at) }}</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="auditLogs.links" class="mt-4 flex justify-center gap-2">
        <Link v-for="link in auditLogs.links" :key="link.label" :href="link.url" v-html="link.label"
          :class="{ 'font-bold': link.active }" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
  auditLogs: Object,
  auditSummary: Array,
  userActivity: Array,
});

const formatDate = (date) => {
  return new Date(date).toLocaleString();
};

const shortModelName = (modelPath) => {
  return modelPath.split('\\').pop();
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
.report-container {
  padding: 2rem;
}

pre {
  background-color: #f3f4f6;
  padding: 0.5rem;
  border-radius: 0.25rem;
  max-height: 200px;
  overflow-y: auto;
}
</style>
