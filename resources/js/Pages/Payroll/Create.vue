<template>
  <AppLayout>
    <div class="max-w-3xl mx-auto">
      <h1 class="text-3xl font-semibold mb-6">Process Payroll</h1>
      <form @submit.prevent="submit" class="bg-white dark:bg-neutral-800 rounded-lg border p-6 space-y-5">
        <div>
          <label class="block text-sm font-medium mb-2">Employee</label>
          <select v-model="form.employee_id" class="w-full border rounded-lg px-4 py-2" required>
            <option value="">Select employee</option>
            <option v-for="employee in employees" :key="employee.id" :value="employee.id">
              {{ employee.first_name }} {{ employee.last_name }}
            </option>
          </select>
        </div>
        <div class="grid md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium mb-2">Period Start</label>
            <input v-model="form.period_start" type="date" class="w-full border rounded-lg px-4 py-2" required />
          </div>
          <div>
            <label class="block text-sm font-medium mb-2">Period End</label>
            <input v-model="form.period_end" type="date" class="w-full border rounded-lg px-4 py-2" required />
          </div>
        </div>
        <div class="grid md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium mb-2">Base Salary</label>
            <input v-model="form.base_salary" type="number" min="0" step="0.01" class="w-full border rounded-lg px-4 py-2" required />
          </div>
          <div>
            <label class="block text-sm font-medium mb-2">Status</label>
            <select v-model="form.status" class="w-full border rounded-lg px-4 py-2" required>
              <option value="draft">Draft</option>
              <option value="approved">Approved</option>
              <option value="paid">Paid</option>
            </select>
          </div>
        </div>
        <div class="flex gap-3">
          <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg">Save Payroll</button>
          <Link href="/payroll" class="border px-5 py-2 rounded-lg">Cancel</Link>
        </div>
      </form>
    </div>
  </AppLayout>
</template>

<script setup>
import { useForm, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps({ employees: Array })
const form = useForm({
  employee_id: '',
  period_start: '',
  period_end: '',
  base_salary: '',
  status: 'draft',
})
const submit = () => form.post('/payroll')
</script>
