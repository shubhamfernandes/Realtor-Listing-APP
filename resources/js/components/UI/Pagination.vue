<template>
    <nav class="flex gap-1" aria-label="Pagination">
      <Link
        v-for="(link, index) in links"
        :key="index"
        class="py-2 px-4 rounded-md"
        :href="link.url ?? ''"
        :class="{
          'bg-indigo-500 dark:bg-indigo-800 text-white': link.active,
          'text-gray-500 pointer-events-none': !link.url
        }"
        v-html="link.label"
      />
    </nav>
  </template>

  <script setup>
  import {Link} from '@inertiajs/vue3'
  defineProps({links: Array})
  </script>

