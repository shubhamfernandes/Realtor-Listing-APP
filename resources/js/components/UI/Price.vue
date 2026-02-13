<template>
    <span>{{ formattedPrice }}</span>
  </template>

  <script setup>
  import { computed } from 'vue';
const props = defineProps(
    {
        price:[Number,String]

    }
)
const formattedPrice = computed(() =>
  new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD'
  }).format(Number(props.price))
);
</script>
