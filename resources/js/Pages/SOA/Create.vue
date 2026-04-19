<template>
  <Layout>
    <div class="create-container">
      <h1>Create Statement of Account</h1>

      <form class="card" @submit.prevent="submit">
        <label>
          Customer
          <select v-model="form.user_id">
            <option disabled value="">Select a user</option>
            <option v-for="user in users" :key="user.id" :value="user.id">
              {{ user.name }} ({{ user.email }})
            </option>
          </select>
        </label>

        <label>
          Billing Period
          <input v-model="form.billing_period" type="text" />
        </label>

        <label>
          Total Amount
          <input v-model="form.total_amount" min="0" step="0.01" type="number" />
        </label>

        <div class="actions">
          <button class="btn btn-primary" type="submit">Create SOA</button>
          <Link class="btn btn-outline" href="/soa">Cancel</Link>
        </div>
      </form>
    </div>
  </Layout>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3'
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

const form = useForm({
  user_id: '',
  billing_period: props.billingPeriod,
  total_amount: '',
})

const submit = () => form.post('/soa')
</script>

<style scoped>
.create-container {
  max-width: 720px;
}

h1 {
  margin-bottom: 20px;
  font-family: 'Cormorant Garamond', serif;
  font-size: 32px;
}

.card {
  background: #fff;
  border: 1px solid var(--border);
  border-radius: 14px;
  padding: 24px;
  display: flex;
  flex-direction: column;
  gap: 16px;
}

label {
  display: flex;
  flex-direction: column;
  gap: 6px;
  font-size: 13px;
}

input,
select {
  border: 1px solid var(--border);
  border-radius: 8px;
  padding: 10px 12px;
}

.actions {
  display: flex;
  gap: 12px;
}

.btn {
  padding: 10px 16px;
  border-radius: 8px;
  text-decoration: none;
  border: none;
  cursor: pointer;
}

.btn-primary {
  background: var(--rose);
  color: #fff;
}

.btn-outline {
  border: 1px solid var(--border);
  color: var(--charcoal);
}
</style>
