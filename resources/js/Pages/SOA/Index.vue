<template>
  <Layout>
    <div class="soa-page">
      <div v-if="message" class="alert alert-success">
        {{ message }}
      </div>
      <div v-if="error" class="alert alert-error">
        {{ error }}
      </div>

      <section v-if="!selectedUserForPreview">
        <div class="stats-grid">
          <div class="stat-card">
            <div class="stat-label">Total Customers</div>
            <div class="stat-value">{{ filteredUsers.length }}</div>
          </div>
          <div class="stat-card">
            <div class="stat-label">Total Amount</div>
            <div class="stat-value">PHP {{ formatCurrency(totalAmount) }}</div>
          </div>
          <div class="stat-card">
            <div class="stat-label">Sent</div>
            <div class="stat-value">{{ sentCount }}</div>
          </div>
          <div class="stat-card">
            <div class="stat-label">Draft</div>
            <div class="stat-value">{{ draftCount }}</div>
          </div>
        </div>

        <div class="search-bar">
          <div class="form-group search-group">
            <label class="form-label">Search Customers</label>
            <input
              v-model="searchQuery"
              class="form-input"
              placeholder="Search customers..."
              type="text"
            />
          </div>
          <div class="form-group period-group">
            <label class="form-label">Billing Period</label>
            <input
              v-model="billingPeriod"
              class="form-input"
              placeholder="e.g., April 2026"
              type="text"
            />
          </div>
          <button
            :disabled="selectedUsers.length === 0"
            class="btn btn-primary bulk-button"
            @click="sendBulk"
          >
            Send Bulk SOA ({{ selectedUsers.length }})
          </button>
        </div>

        <div class="card">
          <div class="card-header">
            <div class="card-title">Customers & Statement of Accounts</div>
            <a
              :href="`/soa/print-all?period=${encodeURIComponent(billingPeriod)}`"
              class="btn btn-gold"
            >
              Print All
            </a>
          </div>
          <div class="table-wrap">
            <table class="tbl">
              <thead>
                <tr>
                  <th class="checkbox-col">
                    <input
                      :checked="
                        filteredUsers.length > 0 &&
                        selectedUsers.length === filteredUsers.length
                      "
                      type="checkbox"
                      @change="toggleAllUsers"
                    />
                  </th>
                  <th>Customer</th>
                  <th>Email</th>
                  <th>Orders</th>
                  <th>Total Amount</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="user in filteredUsers" :key="user.id">
                  <td>
                    <input
                      :checked="selectedUsers.includes(user.id)"
                      type="checkbox"
                      @change="toggleUser(user.id)"
                    />
                  </td>
                  <td>
                    <div class="customer-cell">
                      <div class="avatar">{{ initialFor(user.name) }}</div>
                      <span>{{ user.name }}</span>
                    </div>
                  </td>
                  <td class="muted">{{ user.email }}</td>
                  <td>
                    <span class="badge b-customer">
                      {{ user.orders.length }} order{{ user.orders.length === 1 ? '' : 's' }}
                    </span>
                  </td>
                  <td>
                    <strong>PHP {{ formatCurrency(user.total_amount) }}</strong>
                  </td>
                  <td>
                    <span
                      :class="[
                        'badge',
                        user.soa_status === 'sent' ? 'b-completed' : 'b-pending',
                      ]"
                    >
                      {{ (user.soa_status || 'draft').toUpperCase() }}
                    </span>
                  </td>
                  <td>
                    <div class="actions">
                      <button class="act" @click="previewSOA(user)">
                        Preview
                      </button>
                      <a
                        v-if="user.soa_id"
                        :href="`/soa/${user.soa_id}/pdf?download=1`"
                        class="act"
                      >
                        PDF
                      </a>
                      <button
                        :disabled="user.soa_status === 'sent' || !user.soa_id"
                        class="act rose"
                        @click="sendSingle(user.soa_id)"
                      >
                        Send SOA
                      </button>
                    </div>
                  </td>
                </tr>
                <tr v-if="filteredUsers.length === 0">
                  <td class="empty-row" colspan="7">
                    No customers matched your search.
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="bulk-note">
          Bulk SOA dispatches each email with a 5-second delay between
          recipients via
          <code>SendStatementOfAccountJob::dispatch()->delay(now()->addSeconds($delay))</code>.
          Emails are tested via Mailtrap sandbox.
        </div>
      </section>

      <section v-else class="preview-view">
        <div class="preview-toolbar">
          <button class="btn btn-outline" @click="closePreview">
            Back to SOA List
          </button>
          <div class="preview-actions">
            <a
              :href="`/soa/${selectedUserForPreview.soa_id}/pdf?download=1`"
              class="btn btn-gold"
            >
              Download PDF
            </a>
            <button
              :disabled="
                selectedUserForPreview.soa_status === 'sent' ||
                !selectedUserForPreview.soa_id
              "
              class="btn btn-primary"
              @click="sendCurrentSOA"
            >
              Send via Email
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
                  <strong>{{ selectedUserForPreview.name }}</strong>
                </div>
                <div class="meta-sub">{{ selectedUserForPreview.email }}</div>
              </div>
              <div class="soa-meta-right">
                <div class="meta-lbl">Billing Period</div>
                <div class="meta-val">
                  <strong>{{ billingPeriod }}</strong>
                </div>
                <div class="meta-lbl meta-spaced">Date Issued</div>
                <div class="meta-val">{{ issuedDate }}</div>
              </div>
            </div>

            <p class="soa-intro">
              Dear <strong>{{ selectedUserForPreview.name }}</strong
              >, thank you for being a valued Glamour customer. Please find
              below your Statement of Account for the period of
              <strong>{{ billingPeriod }}</strong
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
                  <tr
                    v-for="order in selectedUserForPreview.orders"
                    :key="order.id"
                  >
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
                  <tr v-if="selectedUserForPreview.orders.length === 0">
                    <td class="empty-row" colspan="6">
                      No orders for this period.
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div class="soa-summary">
              <div class="sum-row">
                <span>Total Orders</span>
                <span>{{ selectedUserForPreview.orders.length }}</span>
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
                <span>PHP {{ formatCurrency(selectedUserForPreview.total_amount) }}</span>
              </div>
            </div>

            <div class="soa-note">
              For any discrepancies, please contact
              <span class="accent">support@glamour.com</span> within 7 days of
              receiving this statement.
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
      </section>
    </div>
  </Layout>
</template>

<script setup>
import { computed, ref } from 'vue'
import { usePage } from '@inertiajs/vue3'
import Layout from '@/Layouts/AppLayout.vue'

const props = defineProps({
  users: {
    type: Array,
    default: () => [],
  },
  billingPeriod: {
    type: String,
    default: '',
  },
})

const page = usePage()
const selectedUsers = ref([])
const billingPeriod = ref(props.billingPeriod)
const searchQuery = ref('')
const selectedUserForPreview = ref(null)

const message = computed(() => page.props.flash?.message)
const error = computed(() => page.props.flash?.error)

const filteredUsers = computed(() => {
  const query = searchQuery.value.trim().toLowerCase()

  if (!query) {
    return props.users
  }

  return props.users.filter((user) => {
    return [user.name, user.email, user.soa_status]
      .filter(Boolean)
      .some((value) => value.toLowerCase().includes(query))
  })
})

const totalAmount = computed(() => {
  return filteredUsers.value.reduce((sum, user) => sum + user.total_amount, 0)
})

const sentCount = computed(() => {
  return filteredUsers.value.filter((user) => user.soa_status === 'sent').length
})

const draftCount = computed(() => {
  return filteredUsers.value.filter((user) => user.soa_status !== 'sent').length
})

const issuedDate = computed(() => {
  return new Intl.DateTimeFormat('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  }).format(new Date())
})

const completedOrders = computed(() => {
  return selectedUserForPreview.value?.orders.filter(
    (order) => order.status?.toLowerCase() === 'completed'
  ).length ?? 0
})

const pendingOrders = computed(() => {
  return selectedUserForPreview.value?.orders.filter(
    (order) => order.status?.toLowerCase() !== 'completed'
  ).length ?? 0
})

const initialFor = (name) => {
  return name?.trim()?.charAt(0)?.toUpperCase() || 'C'
}

const toggleUser = (userId) => {
  const index = selectedUsers.value.indexOf(userId)
  if (index > -1) {
    selectedUsers.value.splice(index, 1)
    return
  }

  selectedUsers.value.push(userId)
}

const toggleAllUsers = () => {
  if (selectedUsers.value.length === filteredUsers.value.length) {
    selectedUsers.value = []
    return
  }

  selectedUsers.value = filteredUsers.value.map((user) => user.id)
}

const previewSOA = (user) => {
  selectedUserForPreview.value = user
}

const closePreview = () => {
  selectedUserForPreview.value = null
}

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

const sendSingle = async (soaId) => {
  if (!soaId) {
    alert('SOA record not found')
    return
  }

  try {
    await fetch(`/soa/${soaId}/send`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content,
      },
    })

    window.location.reload()
  } catch (requestError) {
    console.error('Error sending SOA:', requestError)
  }
}

const sendCurrentSOA = async () => {
  if (!selectedUserForPreview.value?.soa_id) {
    return
  }

  await sendSingle(selectedUserForPreview.value.soa_id)
}

const sendBulk = async () => {
  if (selectedUsers.value.length === 0) {
    alert('Please select at least one customer')
    return
  }

  try {
    await fetch('/soa/bulk/send', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content,
      },
      body: JSON.stringify({
        user_ids: selectedUsers.value,
        period: billingPeriod.value,
      }),
    })

    selectedUsers.value = []
    window.location.reload()
  } catch (requestError) {
    console.error('Error sending bulk SOA:', requestError)
  }
}
</script>

<style scoped>
.soa-page {
  display: flex;
  flex-direction: column;
  gap: 18px;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 14px;
}

.stat-card {
  background: #fff;
  border-radius: 12px;
  padding: 18px 22px;
  border: 1px solid var(--border);
  box-shadow: var(--shadow);
}

.stat-label {
  font-size: 10px;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: var(--muted);
}

.stat-value {
  margin-top: 4px;
  font-family: 'Cormorant Garamond', serif;
  font-size: 30px;
  color: var(--charcoal);
}

.search-bar {
  display: flex;
  gap: 12px;
  align-items: flex-end;
  flex-wrap: wrap;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.search-group {
  flex: 1;
  min-width: 240px;
}

.period-group {
  width: 220px;
}

.form-label {
  font-size: 10px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: var(--muted);
}

.form-input {
  width: 100%;
  padding: 10px 14px;
  border: 1px solid var(--border);
  border-radius: 8px;
  font-size: 13px;
  font-family: 'DM Sans', sans-serif;
  outline: none;
  transition: border-color 0.15s;
}

.form-input:focus {
  border-color: var(--rose);
}

.bulk-button {
  align-self: flex-end;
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

.card {
  background: #fff;
  border-radius: 12px;
  border: 1px solid var(--border);
  box-shadow: var(--shadow);
  overflow: hidden;
}

.card-header {
  padding: 14px 22px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}

.card-title {
  font-weight: 600;
  font-size: 14px;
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

.checkbox-col {
  width: 40px;
}

.customer-cell {
  display: flex;
  align-items: center;
  gap: 9px;
}

.avatar {
  width: 30px;
  height: 30px;
  border-radius: 50%;
  background: var(--rose);
  color: #fff;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  font-weight: 600;
  flex-shrink: 0;
}

.muted {
  color: var(--muted);
}

.badge {
  display: inline-block;
  padding: 3px 9px;
  border-radius: 20px;
  font-size: 10px;
  font-weight: 600;
}

.b-customer {
  background: #e8f5e9;
  color: #1b5e20;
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

.actions {
  display: flex;
  gap: 6px;
  flex-wrap: wrap;
}

.act {
  padding: 4px 10px;
  border-radius: 5px;
  border: 1px solid var(--border);
  background: none;
  font-size: 11px;
  cursor: pointer;
  transition: all 0.15s;
  color: var(--charcoal);
  font-family: 'DM Sans', sans-serif;
  text-decoration: none;
}

.act:hover:not(:disabled) {
  border-color: var(--rose);
  color: var(--rose-dark);
  background: var(--rose-light);
}

.act.rose {
  background: var(--rose);
  color: #fff;
  border-color: var(--rose);
}

.act.rose:hover:not(:disabled) {
  background: var(--rose-dark);
  color: #fff;
}

.act:disabled {
  opacity: 0.45;
  cursor: not-allowed;
}

.bulk-note {
  font-size: 12px;
  color: var(--muted);
  background: var(--cream);
  border-left: 3px solid var(--rose);
  padding: 9px 14px;
  border-radius: 0 7px 7px 0;
}

.preview-view {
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

.alert {
  padding: 11px 16px;
  border-radius: 8px;
  font-size: 13px;
}

.alert-success {
  background: #e8f5e9;
  color: #1b5e20;
  border: 1px solid #a5d6a7;
}

.alert-error {
  background: #fce4e4;
  color: #c0392b;
  border: 1px solid #ef9a9a;
}

.empty-row {
  text-align: center;
  color: var(--muted);
  padding: 20px 22px;
}

@media (max-width: 1080px) {
  .stats-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 720px) {
  .stats-grid {
    grid-template-columns: 1fr;
  }

  .preview-toolbar,
  .card-header,
  .soa-meta {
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
