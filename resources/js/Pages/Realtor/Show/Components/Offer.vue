<template>
<Box>
 <template #header>Offer #{{ offer.id }} <span v-if="offer.accepted_at" class="dark:bg-green-900 dark:text-green-200 bg-green-200 text-green-900 p-1 rounded-md uppercase ml-1">accepeted</span></template>
 <section class="flex items-center justify-between">
      <div>
        <Price :price="offer.amount" class="text-xl" />

        <div class="text-gray-500">
          Difference <Price :price="difference" />
        </div>

        <div class="text-gray-500 text-sm">
          Made by {{ bidderName }}
        </div>

        <div class="text-gray-500 text-sm">
          Made on {{ madeOn }}
        </div>
      </div>
      <div>
        <Link v-if="!isSold"
          class="btn-outline text-xs font-medium"  :href="route('realtor.offer.accept', { offer: offer.id })"
          as="button" method="PUT"
        >
          Accept
        </Link>
      </div>
    </section>
</Box>
</template>


<script setup>
import { Link } from '@inertiajs/vue3';
import Box from '../../../../components/UI/Box.vue';
import Price from '../../../../components/UI/Price.vue';
import { computed } from 'vue';


const props = defineProps({
    offer:Object,
    listingPrice: Number,
    bidderName:String,
    isSold: Boolean,
})

const difference = computed(
  () => props.offer.amount - props.listingPrice,
)
const madeOn = computed(
  () => new Date(props.offer.created_at).toDateString(),
)


// const notSold = computed(() => {
//   return !props.offer.accepted_at && !props.offer.rejected_at;
// });
</script>
