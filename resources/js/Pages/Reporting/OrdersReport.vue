<template>
  <div class="report-container">
    <div class="flex justify-between items-center mb-8">
      <h1 class="text-3xl font-bold">Orders Report</h1>
      <div class="space-x-2">
        <button @click="exportReport('pdf')" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
          📥 Export PDF
        </button>
        <button @click="exportReport('csv')" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
          📊 Export CSV
        </button>
      </div>
    </div>

    <!-- Orders by User -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
      <h2 class="text-xl font-bold mb-4">Orders by User</h2>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-100">
            <tr>
              <th class="text-left p-3">User</th>
              <th class="text-center p-3">Total Orders</th>
              <th class="text-right p-3">Total Amount</th>
              <th class="text-right p-3">Average Amount</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in ordersByUser" :key="item.user_id" class="border-t hover:bg-gray-50">
              <td class="p-3">
                <div class="font-semibold">{{ item.user.name }}</div>
                <div class="text-gray-600 text-xs">{{ item.user.email }}</div>
              </td>
              <td class="text-center p-3 font-bold">{{ item.total_orders }}</td>
              <td class="text-right p-3 font-semibold">${{ formatCurrency(item.total_amount) }}</td>
              <td class="text-right p-3">${{ formatCurrency(item.avg_amount) }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Top Products -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
      <h2 class="text-xl font-bold mb-4">Top 10 Products</h2>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-100">
            <tr>
              <th class="text-left p-3">Product</th>
              <th class="text-center p-3">Order Count</th>
              <th class="text-center p-3">Total Quantity</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in topProducts" :key="item.product_name" class="border-t hover:bg-gray-50">
              <td class="p-3 font-semibold">{{ item.product_name }}</td>
              <td class="text-center p-3">{{ item.order_count }}</td>
              <td class="text-center p-3">{{ item.total_qty }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Monthly Revenue -->
    <div class="bg-white rounded-lg shadow p-6">
      <h2 class="text-xl font-bold mb-4">Monthly Revenue (Last 12 Months)</h2>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-100">
            <tr>
              <th class="text-left p-3">Month</th>
              <th class="text-center p-3">Order Count</th>
              <th class="text-right p-3">Revenue</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in monthlyRevenue" :key="item.month" class="border-t hover:bg-gray-50">
              <td class="p-3 font-semibold">{{ formatMonth(item.month) }}</td>
              <td class="text-center p-3">{{ item.order_count }}</td>
              <td class="text-right p-3 font-semibold">${{ formatCurrency(item.revenue) }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  ordersByUser: Array,
  topProducts: Array,
  monthlyRevenue: Array,
});

const formatCurrency = (value) => {
  return parseFloat(value).toFixed(2);
};

const formatMonth = (monthStr) => {
  const [year, month] = monthStr.split('-');
  return new Date(year, month - 1).toLocaleString('default', { month: 'short', year: 'numeric' });
};

const exportReport = (format) => {
  window.location.href = `/reporting/export/orders/${format}`;
};
</script>

<style scoped>
.report-container {
  padding: 2rem;
}
</style>
