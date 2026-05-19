<script setup>
import { router,Link } from '@inertiajs/vue3';
const logout = () => {
    router.post(route('logout'))
}
defineProps({ title: String })
</script>

<template>
  <Link
      :href="route('logout')"
      method="post"
      as="button"
      class="text-red-600"
  >
      Logout
  </Link>
  <div class="p-6">
    <h1 class="text-2xl font-bold"> {{ title }}</h1>
    <p class="mt-2 text-gray-600">
      Manage users, doctors, patients, and system settings.
    </p>
  </div>
</template>