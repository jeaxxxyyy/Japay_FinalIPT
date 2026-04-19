<template>
  <Layout>
    <div class="soa-detail-page">
      <div class="preview-toolbar">
        <a class="btn btn-outline" href="/soa">Back to SOA List</a>
        <div class="preview-actions">
          <button @click="downloadAndSendEmail" class="btn btn-gold">
            Download PDF & Send Email
          </button>
          <button
            :disabled="soa.status === 'sent'"
            class="btn btn-primary"
            @click="sendEmail"
          >
            Send Email Only
          </button>
          <select v-model="selectedStatus" @change="updateStatus" class="btn btn-info">
            <option value="draft">Draft</option>
            <option value="sent">Sent</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
            <option value="paid">Paid</option>
          </select>
          <button @click="editSOA" class="btn btn-warning">
            Edit
          </button>
          <button @click="deleteSOA" class="btn btn-danger">
            Delete
          </button>
        </div>
      </div>

      <div class="soa-doc">
        <div class="soa-head">
          <div class="soa-brand">Glamour</div>
          <div class="soa-tagline">Cosmetics & Beauty</div>
          <div class="soa-doctitle">Statement of Account</div>
        </div>

        <div class="soa-body">
          <div class="soa-meta">
            <div>
              <div class="meta-lbl">Prepared For</div>
              <div class="meta-val">
                <strong>{{ soa.user.name }}</strong>
              </div>
              <div class="meta-sub">{{ soa.user.email }}</div>
            </div>
            <div class="soa-meta-right">
              <div class="meta-lbl">Billing Period</div>
              <div class="meta-val">
                <strong>{{ soa.billing_period }}</strong>
              </div>
              <div class="meta-lbl meta-spaced">Date Issued</div>
              <div class="meta-val">{{ issuedDate }}</div>
              <template v-if="soa.sent_at">
                <div class="meta-lbl meta-spaced">Sent At</div>
                <div class="meta-val">{{ soa.sent_at }}</div>
              </template>
            </div>
          </div>

          <p class="soa-intro">
            Dear <strong>{{ soa.user.name }}</strong
            >, thank you for being a valued Glamour customer. Please find below
            your Statement of Account for the period of
            <strong>{{ soa.billing_period }}</strong
            >.
          </p>

          <div class="soa-section">Order Details</div>
          <div class="table-wrap">
            <table class="tbl">
              <thead>
                <tr>
                  <th>Order ID</th>
                  <th>Product</th>
                  <th>Qty</th>
                  <th>Date</th>
                  <th>Amount</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="order in orders" :key="order.id">
                  <td>
                    <strong>{{ order.order_number }}</strong>
                  </td>
                  <td>{{ order.product_name }}</td>
                  <td>1</td>
                  <td class="muted">{{ order.ordered_at }}</td>
                  <td>
                    <strong>PHP {{ formatCurrency(order.amount) }}</strong>
                  </td>
                  <td>
                    <span :class="['badge', statusClass(order.status)]">
                      {{ order.status }}
                    </span>
                  </td>
                </tr>
                <tr v-if="orders.length === 0">
                  <td class="empty-row" colspan="6">No orders for this SOA.</td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="soa-summary">
            <div class="sum-row">
              <span>Total Orders</span>
              <span>{{ orders.length }}</span>
            </div>
            <div class="sum-row">
              <span>Completed</span>
              <span>{{ completedOrders }}</span>
            </div>
            <div class="sum-row">
              <span>Pending</span>
              <span>{{ pendingOrders }}</span>
            </div>
            <div class="sum-row total">
              <span>Total Amount</span>
              <span>PHP {{ formatCurrency(soa.total_amount) }}</span>
            </div>
          </div>

          <div class="soa-note">
            For any discrepancies, please contact
            <span class="accent">support@glamour.com</span> within 7 days of
            receiving this statement.
          </div>

          <div v-if="soa.qr_code" class="qr-block">
            <div>
              <div class="meta-lbl">QR Verification</div>
              <p class="qr-text">
                Scan this code to open the Statement of Account reference page.
              </p>
            </div>
            <img :src="soa.qr_code" alt="SOA QR code" class="qr-image" />
          </div>
        </div>

        <div class="soa-foot">
          <div class="soa-foot-brand">Glamour</div>
          <p>
            Glamour Cosmetics & Beauty
            <br />
            This is an automated statement generated by the system.
          </p>
        </div>
      </div>
    </div>
  </Layout>
</template>

<script setup>
import { computed, ref } from 'vue'
import Layout from '@/Layouts/AppLayout.vue'

const props = defineProps({
  soa: {
    type: Object,
    required: true,
  },
  orders: {
    type: Array,
    default: () => [],
  },
})

const selectedStatus = ref(props.soa.status)

const issuedDate = computed(() => {
  return new Intl.DateTimeFormat('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  }).format(new Date())
})

const completedOrders = computed(() => {
  return props.orders.filter(
    (order) => order.status?.toLowerCase() === 'completed'
  ).length
})

const pendingOrders = computed(() => {
  return props.orders.filter(
    (order) => order.status?.toLowerCase() !== 'completed'
  ).length
})

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  }).format(Number(amount || 0))
}

const statusClass = (status) => {
  const normalizedStatus = status?.toLowerCase()

  if (normalizedStatus === 'sent' || normalizedStatus === 'completed') {
    return 'b-completed'
  }

  if (normalizedStatus === 'cancelled') {
    return 'b-cancelled'
  }

  return 'b-pending'
}

const sendEmail = async () => {
  if (!confirm(`Send this SOA to ${props.soa.user.email}?`)) {
    return
  }

  try {
    const response = await fetch(`/soa/${props.soa.id}/send`, {
      method: 'POST',
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')
          .content,
      },
    })

    if (response.ok) {
      window.location.reload()
      return
    }

    alert('Failed to send email')
  } catch (requestError) {
    console.error('Error sending email:', requestError)
    alert('Error sending email')
  }
}

const downloadAndSendEmail = async () => {
  if (!confirm(`Download PDF and send to ${props.soa.user.email}?`)) {
    return
  }

  try {
    // Download the PDF
    window.location.href = `/soa/${props.soa.id}/pdf?download=1`

    // Queue the email to be sent
    const response = await fetch(`/soa/${props.soa.id}/send`, {
      method: 'POST',
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')
          .content,
      },
    })

    if (response.ok) {
      // Reload after a short delay to see the updated status
      setTimeout(() => window.location.reload(), 2000)
      return
    }
  } catch (requestError) {
    console.error('Error:', requestError)
    alert('Error processing request')
  }
}

const updateStatus = async () => {
  if (!confirm(`Update status to ${selectedStatus.value}?`)) {
    selectedStatus.value = props.soa.status
    return
  }

  try {
    const response = await fetch(`/soa/${props.soa.id}/status`, {
      method: 'POST',
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')
          .content,
      },
      body: JSON.stringify({ status: selectedStatus.value }),
    })

    if (response.ok) {
      alert('Status updated successfully')
      window.location.reload()
      return
    }

    alert('Failed to update status')
    selectedStatus.value = props.soa.status
  } catch (error) {
    console.error('Error:', error)
    alert('Error updating status')
    selectedStatus.value = props.soa.status
  }
}

const editSOA = async () => {
  const newAmount = prompt('Enter new total amount:', props.soa.total_amount)
  if (newAmount === null) return

  const newPeriod = prompt('Enter new billing period:', props.soa.billing_period)
  if (newPeriod === null) return

  try {
    const response = await fetch(`/soa/${props.soa.id}`, {
      method: 'PUT',
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')
          .content,
      },
      body: JSON.stringify({
        total_amount: parseFloat(newAmount),
        billing_period: newPeriod,
      }),
    })

    if (response.ok) {
      alert('SOA updated successfully')
      window.location.reload()
      return
    }

    alert('Failed to update SOA')
  } catch (error) {
    console.error('Error:', error)
    alert('Error updating SOA')
  }
}

const deleteSOA = async () => {
  if (!confirm(`Are you sure you want to delete this SOA? This action cannot be undone.`)) {
    return
  }

  try {
    const response = await fetch(`/soa/${props.soa.id}`, {
      method: 'DELETE',
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')
          .content,
      },
    })

    if (response.ok) {
      alert('SOA deleted successfully')
      window.location.href = '/soa'
      return
    }

    alert('Failed to delete SOA')
  } catch (error) {
    console.error('Error:', error)
    alert('Error deleting SOA')
  }
}
</script>

<style scoped>
.soa-detail-page {
  display: flex;
  flex-direction: column;
  gap: 18px;
}

.preview-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  flex-wrap: wrap;
}

.preview-actions {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}

.btn {
  padding: 8px 16px;
  border-radius: 8px;
  border: none;
  font-size: 13px;
  font-family: 'DM Sans', sans-serif;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.15s;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

.btn-primary {
  background: var(--rose);
  color: #fff;
}

.btn-primary:hover:not(:disabled) {
  background: var(--rose-dark);
}

.btn-primary:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.btn-outline {
  background: none;
  border: 1px solid var(--border);
  color: var(--charcoal);
}

.btn-outline:hover {
  border-color: var(--rose);
  color: var(--rose-dark);
}

.btn-gold {
  background: var(--gold);
  color: #fff;
}

.btn-gold:hover {
  background: #a8893e;
}

.btn-info {
  background: #2196f3;
  color: #fff;
  padding: 8px 12px;
}

.btn-info:hover {
  background: #1976d2;
}

.btn-warning {
  background: #ff9800;
  color: #fff;
}

.btn-warning:hover {
  background: #f57c00;
}

.btn-danger {
  background: #f44336;
  color: #fff;
}

.btn-danger:hover {
  background: #d32f2f;
}

.soa-doc {
  background: #fff;
  border-radius: 14px;
  overflow: hidden;
  border: 1px solid var(--border);
}

.soa-head {
  background: linear-gradient(135deg, #8a3f55, #c2748a);
  padding: 34px 36px;
  text-align: center;
  color: #fff;
}

.soa-brand {
  font-family: 'Cormorant Garamond', serif;
  font-size: 28px;
  letter-spacing: 2px;
}

.soa-tagline {
  font-size: 12px;
  opacity: 0.8;
  letter-spacing: 1px;
  margin-top: 3px;
}

.soa-doctitle {
  margin-top: 16px;
  font-size: 16px;
  border-top: 1px solid rgba(255, 255, 255, 0.3);
  padding-top: 14px;
}

.soa-body {
  padding: 28px 34px;
}

.soa-meta {
  display: flex;
  justify-content: space-between;
  gap: 20px;
  margin-bottom: 22px;
}

.soa-meta-right {
  text-align: right;
}

.meta-lbl {
  font-size: 10px;
  text-transform: uppercase;
  letter-spacing: 1.5px;
  color: var(--muted);
  margin-bottom: 3px;
}

.meta-spaced {
  margin-top: 7px;
}

.meta-val {
  font-size: 13px;
}

.meta-sub {
  color: var(--muted);
  font-size: 12px;
}

.soa-intro {
  font-size: 13px;
  line-height: 1.8;
  color: #444;
  margin-bottom: 20px;
}

.soa-section {
  font-size: 14px;
  color: var(--rose-dark);
  border-bottom: 2px solid var(--rose-light);
  padding-bottom: 7px;
  margin-bottom: 12px;
  font-weight: 600;
}

.table-wrap {
  overflow-x: auto;
}

.tbl {
  width: 100%;
  border-collapse: collapse;
}

.tbl th {
  text-align: left;
  padding: 10px 22px;
  font-size: 10px;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: var(--muted);
  background: var(--surface);
  font-weight: 500;
}

.tbl td {
  padding: 12px 22px;
  font-size: 13px;
  border-bottom: 1px solid var(--border);
}

.tbl tr:last-child td {
  border-bottom: none;
}

.tbl tr:hover td {
  background: var(--cream);
}

.badge {
  display: inline-block;
  padding: 3px 9px;
  border-radius: 20px;
  font-size: 10px;
  font-weight: 600;
}

.b-completed {
  background: #e8f5e9;
  color: #1b5e20;
}

.b-pending {
  background: #fff8e1;
  color: #e65100;
}

.b-cancelled {
  background: #fce4e4;
  color: #c0392b;
}

.muted {
  color: var(--muted);
}

.soa-summary {
  background: linear-gradient(135deg, #fdf6f0, #f4dde4);
  border: 1px solid #f0d0da;
  border-radius: 10px;
  padding: 18px 22px;
  margin: 18px 0 20px;
}

.sum-row {
  display: flex;
  justify-content: space-between;
  font-size: 13px;
  color: #555;
  margin-bottom: 6px;
}

.sum-row.total {
  border-top: 1px solid #e0b8c4;
  padding-top: 9px;
  margin-top: 4px;
  font-size: 16px;
  font-weight: 600;
  color: var(--rose-dark);
}

.soa-note {
  background: var(--cream);
  border-left: 4px solid var(--rose);
  padding: 11px 15px;
  border-radius: 0 7px 7px 0;
  font-size: 12px;
  color: #555;
  line-height: 1.7;
}

.qr-block {
  margin-top: 20px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 18px;
  border: 1px solid var(--border);
  border-radius: 12px;
  padding: 16px;
  background: #fffaf7;
}

.qr-text {
  margin: 6px 0 0;
  font-size: 12px;
  color: var(--muted);
  line-height: 1.6;
}

.qr-image {
  width: 110px;
  height: 110px;
  border-radius: 8px;
  background: #fff;
  padding: 8px;
}

.accent {
  color: var(--rose);
}

.soa-foot {
  background: #2c2c2c;
  padding: 20px 36px;
  text-align: center;
}

.soa-foot-brand {
  font-family: 'Cormorant Garamond', serif;
  font-size: 18px;
  color: var(--rose);
  margin-bottom: 4px;
}

.soa-foot p {
  font-size: 11px;
  color: #aaa;
  line-height: 1.8;
}

.empty-row {
  text-align: center;
  color: var(--muted);
  padding: 20px 22px;
}

@media (max-width: 720px) {
  .preview-toolbar,
  .soa-meta,
  .qr-block {
    flex-direction: column;
    align-items: flex-start;
  }

  .soa-meta-right {
    text-align: left;
  }

  .soa-head,
  .soa-body,
  .soa-foot {
    padding-left: 20px;
    padding-right: 20px;
  }

  .tbl th,
  .tbl td {
    padding-left: 12px;
    padding-right: 12px;
  }
}
</style>
