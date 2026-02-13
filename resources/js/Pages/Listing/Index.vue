<template>

<Filters :filters="filters"></Filters>

 <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
    <Listing v-for="listing in listings.data" :key="listing.id" :listing="listing" />
</div>
<div v-if="listings.data.length" class="w-full flex justify-center mt-8 mb-8" >
    <Pagination :links="listings.links"></Pagination>
</div>
  </template>


<script setup>
//since we are passing data we define props

import Pagination from '../../components/UI/Pagination.vue';
import Filters from './Index/Components/Filters.vue';
import Listing from './Index/Components/Listing.vue';
defineProps(
    {
        listings:Object,
        filters:Object
    }
)
</script>
