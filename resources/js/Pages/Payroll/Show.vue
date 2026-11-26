<template>
  <AppLayout>
    <div class="max-w-3xl mx-auto">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-semibold">Payroll Details</h1>
        <div class="flex gap-3">
          <Link :href="`/payroll/${payroll.id}/edit`" class="border px-4 py-2 rounded-lg">Edit</Link>
          <Link href="/payroll" class="border px-4 py-2 rounded-lg">Back</Link>
        </div>
      </div>
      <div class="bg-white dark:bg-neutral-800 rounded-lg border p-6 grid md:grid-cols-2 gap-6">
        <p><b>Employee:</b> {{ payroll.employee.first_name }} {{ payroll.employee.last_name }}</p>
        <p><b>Status:</b> {{ payroll.status }}</p>
        <p><b>Period:</b> {{ payroll.period_start }} - {{ payroll.period_end }}</p>
        <p><b>Base Salary:</b> {{ formatCurrency(payroll.base_salary) }}</p>
        <p><b>Allowances:</b> {{ formatCurrency(payroll.total_allowances) }}</p>
        <p><b>Deductions:</b> {{ formatCurrency(payroll.total_deductions) }}</p>
        <p><b>Gross Pay:</b> {{ formatCurrency(payroll.gross_pay) }}</p>
        <p><b>Net Pay:</b> {{ formatCurrency(payroll.net_pay) }}</p>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps({ payroll: Object })
const formatCurrency = (value) => new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' }).format(value)
</script>
